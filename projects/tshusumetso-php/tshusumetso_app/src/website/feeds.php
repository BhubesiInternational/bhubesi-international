<?php
// Live headlines and market figures for the Markets and ESG advisory pages, fetched from public sources and cached.

declare(strict_types=1);

const FEED_UA = 'Mozilla/5.0 (compatible; TshusumetsoFeeds/1.0; +https://www.tshusumetso.com)';

/** Fetch several URLs at once. Returns [url => body|null]. */
function http_get_many(array $urls, int $timeout = 8): array
{
    $out = array_fill_keys($urls, null);
    if (!function_exists('curl_multi_init')) {
        $ctx = stream_context_create(['http' => ['timeout' => $timeout, 'user_agent' => FEED_UA, 'follow_location' => 1, 'ignore_errors' => false]]);
        foreach ($urls as $u) {
            $body = @file_get_contents($u, false, $ctx);
            $out[$u] = $body === false ? null : $body;
        }
        return $out;
    }
    $mh = curl_multi_init();
    $handles = [];
    foreach ($urls as $u) {
        $ch = curl_init($u);
        curl_setopt_array($ch, [
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_FOLLOWLOCATION => true,
            CURLOPT_MAXREDIRS => 3,
            CURLOPT_TIMEOUT => $timeout,
            CURLOPT_CONNECTTIMEOUT => 5,
            CURLOPT_USERAGENT => FEED_UA,
            CURLOPT_ENCODING => '',
            CURLOPT_HTTPHEADER => ['Accept: application/rss+xml, application/xml, text/xml, application/json;q=0.9, */*;q=0.5'],
            CURLOPT_PROTOCOLS => CURLPROTO_HTTPS,
        ]);
        curl_multi_add_handle($mh, $ch);
        $handles[$u] = $ch;
    }
    do {
        $status = curl_multi_exec($mh, $running);
        if ($running) curl_multi_select($mh, 1.0);
    } while ($running && $status === CURLM_OK);
    foreach ($handles as $u => $ch) {
        $code = (int) curl_getinfo($ch, CURLINFO_RESPONSE_CODE);
        $body = curl_multi_getcontent($ch);
        if ($code >= 200 && $code < 300 && is_string($body) && $body !== '') $out[$u] = $body;
        else error_log("Feed source {$u} answered {$code}");
        curl_multi_remove_handle($mh, $ch);
        curl_close($ch);
    }
    curl_multi_close($mh);
    return $out;
}

// --- RSS --------------------------------------------------------------------------------------------------------

function feed_decode(string $s): string
{
    $s = preg_replace('/<!\[CDATA\[(.*?)\]\]>/s', '$1', $s);
    $s = strip_tags($s);
    $s = html_entity_decode($s, ENT_QUOTES | ENT_HTML5, 'UTF-8');
    return trim(preg_replace('/\s+/u', ' ', $s));
}

function feed_tag(string $block, string $name): string
{
    $n = preg_quote($name, '/');
    return preg_match("/<{$n}(?:\\s[^>]*)?>(.*?)<\\/{$n}>/is", $block, $m) ? feed_decode($m[1]) : '';
}

/** Items of an RSS 2.0, RDF or Atom document: [title, url, ts, text]. Tolerant of messy feeds. */
function parse_feed(string $xml): array
{
    preg_match_all('/<(item|entry)[\s>].*?<\/\1>/is', $xml, $m);
    $items = [];
    foreach ($m[0] as $b) {
        $url = feed_tag($b, 'link');
        if ($url === '' && preg_match('/<link[^>]*href="([^"]+)"/i', $b, $lm)) $url = html_entity_decode($lm[1]);
        $when = feed_tag($b, 'pubDate') ?: feed_tag($b, 'dc:date') ?: feed_tag($b, 'published') ?: feed_tag($b, 'updated');
        $ts = $when ? strtotime($when) : false;
        preg_match_all('/<category[^>]*>(.*?)<\/category>/is', $b, $cm);
        $title = feed_tag($b, 'title');
        if ($title === '' || !preg_match('#^https://#', $url)) continue;
        $items[] = [
            'title' => mb_substr($title, 0, 300),
            'url' => $url,
            'ts' => $ts ?: 0,
            'text' => feed_tag($b, 'description') . ' ' . implode(', ', array_map('feed_decode', $cm[1])),
        ];
    }
    return $items;
}

function read_feeds(array $sources): array
{
    $bodies = http_get_many(array_column($sources, 'url'));
    $all = [];
    foreach ($sources as $s) {
        $body = $bodies[$s['url']] ?? null;
        if (!$body) continue;
        foreach (parse_feed($body) as $item) {
            if (isset($s['keep']) && !preg_match($s['keep'], $item['title'] . ' ' . $item['text'])) continue;
            $all[] = $item + ['source' => $s['name']];
        }
    }
    return $all;
}

/** Newest first, no duplicates, at most $perSource from each source and $total overall. */
function newest_items(array $items, int $perSource, int $total): array
{
    usort($items, fn($a, $b) => $b['ts'] <=> $a['ts']);
    $seen = [];
    $count = [];
    $out = [];
    foreach ($items as $i) {
        $key = strtok($i['url'], '?');
        if (isset($seen[$key]) || ($count[$i['source']] ?? 0) >= $perSource) continue;
        $seen[$key] = true;
        $count[$i['source']] = ($count[$i['source']] ?? 0) + 1;
        $out[] = $i;
        if (count($out) >= $total) break;
    }
    return $out;
}

// Daily Maverick's feed covers everything, sport included: keep only the relevant stories.
const FEED_BUSINESS = '/\b(business|econom|financ|invest|bank|market|budget|tax|treasury|reserve bank|sarb|jse|loan|debt|capital|funding|infrastructure|energy|electric|eskom|mining|climate|esg|sustainab|green|carbon)/i';
const FEED_SUSTAINABILITY = '/\b(climate|esg|sustainab|green|carbon|emission|renewable|solar|wind power|energy transition|just transition|environment|pollut|water|drought|flood|biodivers|conservation|mining)/i';

// --- markets ----------------------------------------------------------------------------------------------------

function build_markets_feed(): array
{
    $now = time();
    $from = date('Y-m-d', $now - 10 * 86400);
    $fxUrl = "https://api.frankfurter.dev/v1/{$from}..?base=ZAR&symbols=USD,EUR,GBP";
    $metalUrls = ['XAU' => 'https://api.gold-api.com/price/XAU', 'XAG' => 'https://api.gold-api.com/price/XAG'];
    $sources = [
        ['name' => 'Daily Maverick', 'url' => 'https://www.dailymaverick.co.za/dmrss/', 'keep' => FEED_BUSINESS],
        ['name' => 'Moneyweb', 'url' => 'https://www.moneyweb.co.za/feed/'],
        ['name' => 'ESG Today', 'url' => 'https://www.esgtoday.com/feed/'],
        ['name' => 'Carbon Brief', 'url' => 'https://www.carbonbrief.org/feed'],
    ];
    $bodies = http_get_many(array_merge([$fxUrl], array_values($metalUrls)));

    // Rand per unit of each currency for the latest two published days, so the page can show the day's change.
    $fx = null;
    $series = json_decode((string) $bodies[$fxUrl], true);
    if (is_array($series) && !empty($series['rates'])) {
        $days = array_keys($series['rates']);
        sort($days);
        $last = $series['rates'][end($days)];
        $prev = count($days) > 1 ? $series['rates'][$days[count($days) - 2]] : null;
        $perRand = fn($rates, $code) => !empty($rates[$code]) ? round(1 / $rates[$code], 4) : null;
        $items = [];
        foreach (['USD' => 'US dollar', 'EUR' => 'Euro', 'GBP' => 'British pound'] as $code => $name) {
            $value = $perRand($last, $code);
            if ($value) $items[] = ['code' => $code, 'name' => $name, 'value' => $value, 'prev' => $perRand($prev, $code)];
        }
        $fx = ['date' => end($days), 'items' => $items, 'at' => $now];
    }

    $usdZar = null;
    foreach ($fx['items'] ?? [] as $i) if ($i['code'] === 'USD') $usdZar = $i['value'];
    $metals = [];
    foreach (['XAU' => 'Gold', 'XAG' => 'Silver'] as $code => $name) {
        $q = json_decode((string) $bodies[$metalUrls[$code]], true);
        $usd = isset($q['price']) ? round((float) $q['price'], 2) : 0;
        if ($usd > 0) $metals[] = ['code' => $code, 'name' => $name, 'usd' => $usd, 'zar' => $usdZar ? round($usd * $usdZar, 2) : null];
    }

    $headlines = array_map(
        fn($i) => ['title' => $i['title'], 'url' => $i['url'], 'source' => $i['source'], 'ts' => $i['ts']],
        newest_items(read_feeds($sources), 4, 14)
    );
    if (!$fx && !$metals && !$headlines) throw new RuntimeException('No market source answered.');
    return ['refreshed' => $now, 'fx' => $fx, 'metals' => $metals ? ['items' => $metals, 'at' => $now] : null, 'headlines' => $headlines];
}

// --- ESG intelligence -------------------------------------------------------------------------------------------

function esg_lenses(): array
{
    return [
        'regulation' => '/\b(regulat|law|legislat|rule|directive|disclosure|mandate|compliance|court|lawsuit|ruling|policy|ban|standard|cop\d*|treaty|agreement|parliament|minister)/i',
        'finance' => '/\b(financ|invest|fund|bank|bond|loan|capital|insur|lender|investor|asset manager|credit|debt|blended|dfi|development finance)/i',
        'climate' => '/\b(climate|emission|carbon|warming|heat|drought|flood|fossil|coal|gas|oil|renewable|solar|wind|energy|net[- ]zero|decarboni|methane|cyclone|wildfire)/i',
        'nature' => '/\b(nature|biodivers|forest|deforest|species|wildlife|ocean|marine|wetland|ecosystem|conservation|habitat|mangrove|reef|water)/i',
        'social' => '/\b(communit|worker|labou?r|human rights|indigenous|health|displace|gender|women|child|poverty|livelihood|just transition|resettle)/i',
    ];
}

/** African countries: name, approximate centre (lon, lat) for the dot map, and an optional custom pattern. */
function esg_countries(): array
{
    $list = [
        ['Algeria', 2.6, 28.0], ['Angola', 17.9, -11.2], ['Benin', 2.3, 9.3], ['Botswana', 24.7, -22.3], ['Burkina Faso', -1.6, 12.2],
        ['Burundi', 29.9, -3.4], ['Cameroon', 12.4, 7.4], ['Cape Verde', -23.6, 15.1], ['Central African Republic', 20.9, 6.6],
        ['Chad', 18.7, 15.5], ['Comoros', 43.9, -11.9], ['DR Congo', 21.8, -4.0, '/\b(DRC|DR Congo|Democratic Republic of (the )?Congo)\b/'],
        ['Republic of the Congo', 15.8, -0.2, '/\b(Republic of (the )?Congo|Congo-Brazzaville|Brazzaville)\b/'], ['Djibouti', 42.6, 11.8],
        ['Egypt', 30.8, 26.8], ['Equatorial Guinea', 10.3, 1.6], ['Eritrea', 39.8, 15.2], ['Eswatini', 31.5, -26.5, '/\b(Eswatini|Swaziland)\b/'],
        ['Ethiopia', 40.5, 9.1], ['Gabon', 11.6, -0.8], ['Gambia', -15.3, 13.4], ['Ghana', -1.0, 7.9], ['Guinea-Bissau', -15.2, 12.0],
        ['Guinea', -9.7, 9.9, '/\bGuinea\b(?!-Bissau)(?<!Equatorial Guinea)(?<!Papua New Guinea)/'], ['Ivory Coast', -5.5, 7.5, '/\b(Ivory Coast|C[oô]te d.Ivoire)\b/u'],
        ['Kenya', 37.9, 0.2], ['Lesotho', 28.2, -29.6], ['Liberia', -9.4, 6.4], ['Libya', 17.2, 26.3], ['Madagascar', 46.9, -18.8],
        ['Malawi', 34.3, -13.3], ['Mali', -4.0, 17.6], ['Mauritania', -10.9, 21.0], ['Mauritius', 57.6, -20.3], ['Morocco', -7.1, 31.8],
        ['Mozambique', 35.5, -18.7], ['Namibia', 18.5, -22.6], ['Niger', 8.1, 17.6, '/\bNiger\b(?!ia)/'], ['Nigeria', 8.7, 9.1],
        ['Rwanda', 29.9, -1.9], ['Senegal', -14.5, 14.5], ['Seychelles', 55.5, -4.7], ['Sierra Leone', -11.8, 8.5], ['Somalia', 46.2, 5.2],
        ['South Africa', 24.7, -29.0, "/\\b(South Africa|SA's|Johannesburg|Cape Town|Durban|Pretoria|Eskom|Gauteng)\\b/"],
        ['South Sudan', 31.3, 6.9], ['Sudan', 30.2, 12.9, '/\b(?<!South )Sudan\b/'], ['Tanzania', 34.9, -6.4], ['Togo', 0.8, 8.6],
        ['Tunisia', 9.5, 33.9], ['Uganda', 32.3, 1.4], ['Zambia', 27.8, -13.1], ['Zimbabwe', 29.2, -19.0],
    ];
    return array_map(fn($c) => ['name' => $c[0], 'lon' => $c[1], 'lat' => $c[2], 're' => $c[3] ?? '/\b' . preg_quote($c[0], '/') . '\b/'], $list);
}

function esg_frameworks(): array
{
    return [
        'Equator Principles' => '/\bEquator Principles?\b/i',
        'IFC Performance Standards' => '/\b(IFC|International Finance Corporation)\b|performance standards?/i',
        'EU Taxonomy' => '/\b(EU|green) taxonomy\b/i',
        'CSRD and CSDDD' => '/\b(CSRD|CSDDD|CS3D|due diligence directive|sustainability reporting directive)\b/i',
        'ISSB and IFRS S1/S2' => '/\b(ISSB|IFRS S1|IFRS S2|IFRS sustainability)\b/i',
        'TCFD and TNFD' => '/\b(TCFD|TNFD)\b/i',
        'Green and sustainability-linked debt' => '/\b(green bond|green loan|sustainability[- ]linked|social bond|blue bond|transition bond|green finance)/i',
        'Carbon markets' => '/\b(carbon (credit|market|offset|pric|tax)|emissions? trading|ETS|Article 6)\b/i',
    ];
}

function esg_classify(array $item): array
{
    $text = $item['title'] . ' ' . $item['text'];
    $lenses = [];
    foreach (esg_lenses() as $k => $re) if (preg_match($re, $text)) $lenses[] = $k;
    $countries = [];
    foreach (esg_countries() as $c) if (preg_match($c['re'], $text)) $countries[] = $c['name'];
    if ($countries || preg_match('/\b(Africa|African|Sahel|Sahara|Congo Basin|SADC|ECOWAS|AfDB|African Union)\b/', $text) || $item['source'] === 'AllAfrica') {
        $lenses[] = 'africa';
    }
    $frameworks = [];
    foreach (esg_frameworks() as $k => $re) if (preg_match($re, $text)) $frameworks[] = $k;
    $level = preg_match('/\b(killed|deaths?|disaster|catastroph|emergency|famine|state of disaster|spill|explosion)\b/i', $item['title']) ? 'critical'
        : (preg_match('/\b(lawsuit|sued|fine[ds]?|penalt|ban(ned|s)?|record|crisis|warn(s|ing)|protest|halt|suspend|investigat|breach|flood|drought|cyclone|wildfire|heatwave|lock in)\b/i', $item['title']) ? 'high' : 'normal');
    return ['title' => $item['title'], 'url' => $item['url'], 'source' => $item['source'], 'ts' => $item['ts'],
        'lenses' => $lenses, 'countries' => $countries, 'frameworks' => $frameworks, 'level' => $level];
}

function build_esg_feed(): array
{
    $now = time();
    $sources = [
        ['name' => 'Inside Climate News', 'url' => 'https://insideclimatenews.org/feed/'],
        ['name' => 'Mongabay', 'url' => 'https://news.mongabay.com/feed/'],
        ['name' => 'AllAfrica', 'url' => 'https://allafrica.com/tools/headlines/rdf/environment/headlines.rdf'],
        ['name' => 'UN News', 'url' => 'https://news.un.org/feed/subscribe/en/news/topic/climate-change/feed/rss.xml'],
        ['name' => 'Carbon Brief', 'url' => 'https://www.carbonbrief.org/feed'],
        ['name' => 'ESG Today', 'url' => 'https://www.esgtoday.com/feed/'],
        ['name' => 'Climate Home', 'url' => 'https://www.climatechangenews.com/feed/'],
        ['name' => 'Daily Maverick', 'url' => 'https://www.dailymaverick.co.za/dmrss/', 'keep' => FEED_SUSTAINABILITY],
    ];
    $recent = array_filter(read_feeds($sources), fn($i) => !$i['ts'] || $i['ts'] > $now - 14 * 86400);
    $items = array_map('esg_classify', newest_items($recent, 8, 60));
    if (!$items) throw new RuntimeException('No ESG source answered.');

    $map = [];
    foreach (esg_countries() as $c) {
        $n = count(array_filter($items, fn($i) => in_array($c['name'], $i['countries'], true)));
        if ($n) $map[] = ['name' => $c['name'], 'lon' => $c['lon'], 'lat' => $c['lat'], 'count' => $n];
    }
    usort($map, fn($a, $b) => $b['count'] <=> $a['count']);
    $frameworks = [];
    foreach (array_keys(esg_frameworks()) as $k) $frameworks[$k] = count(array_filter($items, fn($i) => in_array($k, $i['frameworks'], true)));
    $lenses = [];
    foreach ([...array_keys(esg_lenses()), 'africa'] as $k) $lenses[$k] = count(array_filter($items, fn($i) => in_array($k, $i['lenses'], true)));

    return [
        'refreshed' => $now,
        'sources' => count(array_unique(array_column($items, 'source'))),
        'items' => array_values($items),
        'map' => $map,
        'frameworks' => $frameworks,
        'lenses' => $lenses,
    ];
}

/** Serve a feed from a file cache; rebuild it when older than $ttl seconds, keep the old copy if a rebuild fails. */
function feed_response(string $name, callable $build, int $ttl): never
{
    $file = STORAGE . "/cache/feed-{$name}.json";
    $age = is_file($file) ? time() - filemtime($file) : PHP_INT_MAX;
    $json = $age < $ttl ? @file_get_contents($file) : false;

    if ($json === false) {
        $lock = fopen($file . '.lock', 'c');
        if ($lock && flock($lock, LOCK_EX | LOCK_NB)) {
            try {
                $data = $build();
                $json = json_encode($data, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);
                file_put_contents($file . '.tmp', $json);
                rename($file . '.tmp', $file);
            } catch (Throwable $e) {
                error_log("Feed {$name} failed: " . $e->getMessage());
            } finally {
                flock($lock, LOCK_UN);
            }
        }
        if ($lock) fclose($lock);
        if ($json === false && is_file($file)) $json = file_get_contents($file); // another request is rebuilding
    }
    if (!$json) {
        http_response_code(503);
        header('Content-Type: application/json; charset=utf-8');
        header('Cache-Control: no-store');
        exit('{"error":"unavailable"}');
    }
    header('Content-Type: application/json; charset=utf-8');
    header('Cache-Control: public, max-age=60');
    echo $json;
    exit;
}
