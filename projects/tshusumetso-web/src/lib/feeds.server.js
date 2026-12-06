// The live data behind the Markets page and the ESG advisory page's intelligence panel. These replace the original
// site's markets-data.php and esg-data.php and return the same JSON shapes, so the page scripts are unchanged.
//
// Everything here is public information from public sources: exchange rates (Frankfurter, which republishes ECB
// reference rates), metal spot prices (gold-api.com) and publishers' RSS headlines. Nothing is stored. Each feed is
// cached in memory for a few minutes per worker, and the routes add a shared-cache header, so a busy page does not
// turn into a burst of requests to the publishers.
//
// workerd has no DOMParser, so RSS is read with a small tolerant parser (RSS 2.0, RDF and Atom).

const UA = "Mozilla/5.0 (compatible; TshusumetsoFeeds/1.0; +https://www.tshusumetso.com)";
const TIMEOUT_MS = 8000;

async function get(url, accept) {
  const ctl = new AbortController();
  const timer = setTimeout(() => ctl.abort(), TIMEOUT_MS);
  try {
    const res = await fetch(url, { headers: { "User-Agent": UA, Accept: accept }, signal: ctl.signal, redirect: "follow" });
    if (!res.ok) throw new Error(`${url} answered ${res.status}`);
    return accept.includes("json") ? await res.json() : await res.text();
  } finally {
    clearTimeout(timer);
  }
}

// ---------------------------------------------------------------------------------------------------------------
// RSS

const ENTITIES = {
  amp: "&",
  lt: "<",
  gt: ">",
  quot: '"',
  apos: "'",
  nbsp: " ",
  rsquo: "’",
  lsquo: "‘",
  rdquo: "”",
  ldquo: "“",
  ndash: "–",
  mdash: "—",
  hellip: "…",
};

function decode(s) {
  return s
    .replace(/<!\[CDATA\[([\s\S]*?)\]\]>/g, "$1")
    .replace(/<[^>]+>/g, "")
    .replace(/&#x([0-9a-f]+);/gi, (_, h) => String.fromCodePoint(parseInt(h, 16)))
    .replace(/&#(\d+);/g, (_, d) => String.fromCodePoint(Number(d)))
    .replace(/&([a-z]+);/gi, (m, n) => ENTITIES[n.toLowerCase()] ?? m)
    .replace(/\s+/g, " ")
    .trim();
}

function tag(block, name) {
  const m = block.match(new RegExp(`<${name}(?:\\s[^>]*)?>([\\s\\S]*?)</${name}>`, "i"));
  return m ? decode(m[1]) : "";
}

function link(block) {
  const text = tag(block, "link");
  if (text) return text;
  const atom = block.match(/<link[^>]*?href="([^"]+)"[^>]*?(?:rel="alternate")?[^>]*\/?>/i);
  return atom ? atom[1] : "";
}

export function parseFeed(xml) {
  const blocks = xml.match(/<(item|entry)[\s>][\s\S]*?<\/\1>/gi) || [];
  return blocks
    .map((b) => {
      const when = tag(b, "pubDate") || tag(b, "dc:date") || tag(b, "published") || tag(b, "updated");
      const ts = Math.floor(Date.parse(when) / 1000);
      const categories = [...b.matchAll(/<category[^>]*>([\s\S]*?)<\/category>/gi)].map((m) => decode(m[1])).join(", ");
      return { title: tag(b, "title"), url: link(b), ts: Number.isFinite(ts) ? ts : 0, text: `${tag(b, "description")} ${categories}` };
    })
    .filter((i) => i.title && /^https:\/\//.test(i.url));
}

async function readFeed(source) {
  try {
    const items = parseFeed(await get(source.url, "application/rss+xml, application/xml, text/xml"));
    return (source.keep ? items.filter(source.keep) : items).map((i) => ({ ...i, source: source.name }));
  } catch (error) {
    console.warn(`feed ${source.name} unavailable: ${error?.message || error}`);
    return [];
  }
}

// Daily Maverick's feed covers everything, sport included: keep its business, finance and sustainability stories.
const BUSINESS =
  /\b(business|econom|financ|invest|bank|market|budget|tax|treasury|reserve bank|sarb|jse|loan|debt|capital|funding|infrastructure|energy|electric|eskom|mining|climate|esg|sustainab|green|carbon)/i;
const onTopic = (i) => BUSINESS.test(`${i.title} ${i.text}`);
const SUSTAINABILITY =
  /\b(climate|esg|sustainab|green|carbon|emission|renewable|solar|wind power|energy transition|just transition|environment|pollut|water|drought|flood|biodivers|conservation|mining)/i;
const onEsg = (i) => SUSTAINABILITY.test(`${i.title} ${i.text}`);

// ---------------------------------------------------------------------------------------------------------------
// Markets: rand exchange rates, gold and silver, business headlines

const FX = [
  ["USD", "US dollar"],
  ["EUR", "Euro"],
  ["GBP", "British pound"],
];
const METALS = [
  ["XAU", "Gold"],
  ["XAG", "Silver"],
];
const MARKET_SOURCES = [
  { name: "Daily Maverick", url: "https://www.dailymaverick.co.za/dmrss/", keep: onTopic },
  { name: "Moneyweb", url: "https://www.moneyweb.co.za/feed/" },
  { name: "ESG Today", url: "https://www.esgtoday.com/feed/" },
  { name: "Carbon Brief", url: "https://www.carbonbrief.org/feed" },
];

// Rand per unit of each currency for the latest two published days, so the page can show the day's change.
async function fxBoard(now) {
  try {
    const from = new Date((now - 10 * 86400) * 1000).toISOString().slice(0, 10);
    const series = await get(
      `https://api.frankfurter.dev/v1/${from}..?base=ZAR&symbols=${FX.map((f) => f[0]).join(",")}`,
      "application/json",
    );
    const days = Object.keys(series.rates || {}).sort();
    if (!days.length) return null;
    const last = series.rates[days[days.length - 1]];
    const prev = days.length > 1 ? series.rates[days[days.length - 2]] : null;
    const perRand = (rates, code) => (rates && rates[code] ? Math.round((1 / rates[code]) * 10000) / 10000 : null);
    const items = FX.map(([code, name]) => ({ code, name, value: perRand(last, code), prev: perRand(prev, code) })).filter((i) => i.value);
    return { date: days[days.length - 1], items, at: now };
  } catch {
    return null;
  }
}

async function metalsBoard(now, fx) {
  const usdZar = fx?.items.find((i) => i.code === "USD")?.value;
  const items = await Promise.all(
    METALS.map(async ([code, name]) => {
      try {
        const q = await get(`https://api.gold-api.com/price/${code}`, "application/json");
        const usd = Math.round(Number(q.price) * 100) / 100;
        if (!Number.isFinite(usd) || usd <= 0) return null;
        return { code, name, usd, zar: usdZar ? Math.round(usd * usdZar * 100) / 100 : null };
      } catch {
        return null;
      }
    }),
  );
  const ok = items.filter(Boolean);
  return ok.length ? { items: ok, at: now } : null;
}

function newest(items, perSource, total) {
  const counts = {};
  const seen = new Set();
  return items
    .sort((a, b) => b.ts - a.ts)
    .filter((i) => {
      const key = i.url.split("?")[0];
      if (seen.has(key) || (counts[i.source] || 0) >= perSource) return false;
      seen.add(key);
      counts[i.source] = (counts[i.source] || 0) + 1;
      return true;
    })
    .slice(0, total);
}

export async function buildMarkets() {
  const now = Math.floor(Date.now() / 1000);
  const fx = await fxBoard(now);
  const [metals, news] = await Promise.all([metalsBoard(now, fx), Promise.all(MARKET_SOURCES.map(readFeed))]);
  const headlines = newest(news.flat(), 4, 14).map(({ title, url, source, ts }) => ({ title, url, source, ts }));
  return { refreshed: now, fx, metals, headlines };
}

// ---------------------------------------------------------------------------------------------------------------
// ESG intelligence: stories tagged by lens, African country, framework and severity

const ESG_SOURCES = [
  { name: "Inside Climate News", url: "https://insideclimatenews.org/feed/" },
  { name: "Mongabay", url: "https://news.mongabay.com/feed/" },
  { name: "AllAfrica", url: "https://allafrica.com/tools/headlines/rdf/environment/headlines.rdf" },
  { name: "UN News", url: "https://news.un.org/feed/subscribe/en/news/topic/climate-change/feed/rss.xml" },
  { name: "Carbon Brief", url: "https://www.carbonbrief.org/feed" },
  { name: "ESG Today", url: "https://www.esgtoday.com/feed/" },
  { name: "Climate Home", url: "https://www.climatechangenews.com/feed/" },
  { name: "Daily Maverick", url: "https://www.dailymaverick.co.za/dmrss/", keep: onEsg },
];

const LENSES = {
  regulation:
    /\b(regulat|law|legislat|rule|directive|disclosure|mandate|compliance|court|lawsuit|ruling|policy|ban|standard|cop\d*|treaty|agreement|parliament|minister)/i,
  finance: /\b(financ|invest|fund|bank|bond|loan|capital|insur|lender|investor|asset manager|credit|debt|blended|dfi|development finance)/i,
  climate:
    /\b(climate|emission|carbon|warming|heat|drought|flood|fossil|coal|gas|oil|renewable|solar|wind|energy|net[- ]zero|decarboni|methane|cyclone|wildfire)/i,
  nature: /\b(nature|biodivers|forest|deforest|species|wildlife|ocean|marine|wetland|ecosystem|conservation|habitat|mangrove|reef|water)/i,
  social:
    /\b(communit|worker|labou?r|human rights|indigenous|health|displace|gender|women|child|poverty|livelihood|just transition|resettle)/i,
};

// African countries with an approximate centre for the dot map.
const COUNTRIES = [
  ["Algeria", 2.6, 28.0],
  ["Angola", 17.9, -11.2],
  ["Benin", 2.3, 9.3],
  ["Botswana", 24.7, -22.3],
  ["Burkina Faso", -1.6, 12.2],
  ["Burundi", 29.9, -3.4],
  ["Cameroon", 12.4, 7.4],
  ["Cape Verde", -23.6, 15.1],
  ["Central African Republic", 20.9, 6.6],
  ["Chad", 18.7, 15.5],
  ["Comoros", 43.9, -11.9],
  ["DR Congo", 21.8, -4.0, /\b(DRC|DR Congo|Democratic Republic of (the )?Congo)\b/],
  ["Republic of the Congo", 15.8, -0.2, /\b(Republic of (the )?Congo|Congo-Brazzaville|Brazzaville)\b/],
  ["Djibouti", 42.6, 11.8],
  ["Egypt", 30.8, 26.8],
  ["Equatorial Guinea", 10.3, 1.6],
  ["Eritrea", 39.8, 15.2],
  ["Eswatini", 31.5, -26.5, /\b(Eswatini|Swaziland)\b/],
  ["Ethiopia", 40.5, 9.1],
  ["Gabon", 11.6, -0.8],
  ["Gambia", -15.3, 13.4],
  ["Ghana", -1.0, 7.9],
  ["Guinea-Bissau", -15.2, 12.0],
  ["Guinea", -9.7, 9.9, /\bGuinea\b(?!-Bissau)(?<!Equatorial Guinea)(?<!Papua New Guinea)/],
  ["Ivory Coast", -5.5, 7.5, /\b(Ivory Coast|C[oô]te d.Ivoire)\b/],
  ["Kenya", 37.9, 0.2],
  ["Lesotho", 28.2, -29.6],
  ["Liberia", -9.4, 6.4],
  ["Libya", 17.2, 26.3],
  ["Madagascar", 46.9, -18.8],
  ["Malawi", 34.3, -13.3],
  ["Mali", -4.0, 17.6],
  ["Mauritania", -10.9, 21.0],
  ["Mauritius", 57.6, -20.3],
  ["Morocco", -7.1, 31.8],
  ["Mozambique", 35.5, -18.7],
  ["Namibia", 18.5, -22.6],
  ["Niger", 8.1, 17.6, /\bNiger\b(?!ia)/],
  ["Nigeria", 8.7, 9.1],
  ["Rwanda", 29.9, -1.9],
  ["Senegal", -14.5, 14.5],
  ["Seychelles", 55.5, -4.7],
  ["Sierra Leone", -11.8, 8.5],
  ["Somalia", 46.2, 5.2],
  ["South Africa", 24.7, -29.0, /\b(South Africa|SA's|Johannesburg|Cape Town|Durban|Pretoria|Eskom|Gauteng)\b/],
  ["South Sudan", 31.3, 6.9],
  ["Sudan", 30.2, 12.9, /\b(?<!South )Sudan\b/],
  ["Tanzania", 34.9, -6.4],
  ["Togo", 0.8, 8.6],
  ["Tunisia", 9.5, 33.9],
  ["Uganda", 32.3, 1.4],
  ["Zambia", 27.8, -13.1],
  ["Zimbabwe", 29.2, -19.0],
].map(([name, lon, lat, re]) => ({ name, lon, lat, re: re || new RegExp(`\\b${name}\\b`) }));

const AFRICA = /\b(Africa|African|Sahel|Sahara|Congo Basin|SADC|ECOWAS|AfDB|African Union)\b/;

const FRAMEWORKS = {
  "Equator Principles": /\bEquator Principles?\b/i,
  "IFC Performance Standards": /\b(IFC|International Finance Corporation)\b|performance standards?/i,
  "EU Taxonomy": /\b(EU|green) taxonomy\b/i,
  "CSRD and CSDDD": /\b(CSRD|CSDDD|CS3D|due diligence directive|sustainability reporting directive)\b/i,
  "ISSB and IFRS S1/S2": /\b(ISSB|IFRS S1|IFRS S2|IFRS sustainability)\b/i,
  "TCFD and TNFD": /\b(TCFD|TNFD)\b/i,
  "Green and sustainability-linked debt":
    /\b(green bond|green loan|sustainability[- ]linked|social bond|blue bond|transition bond|green finance)/i,
  "Carbon markets": /\b(carbon (credit|market|offset|pric|tax)|emissions? trading|ETS|Article 6)\b/i,
};

const CRITICAL = /\b(killed|deaths?|disaster|catastroph|emergency|famine|state of disaster|spill|explosion)\b/i;
const HIGH =
  /\b(lawsuit|sued|fine[ds]?|penalt|ban(ned|s)?|record|crisis|warn(s|ing)|protest|halt|suspend|investigat|breach|flood|drought|cyclone|wildfire|heatwave|lock in)\b/i;

export function classify(item) {
  const text = `${item.title} ${item.text}`;
  const head = item.title;
  const lenses = Object.keys(LENSES).filter((k) => LENSES[k].test(text));
  const countries = COUNTRIES.filter((c) => c.re.test(text)).map((c) => c.name);
  if (countries.length || AFRICA.test(text) || item.source === "AllAfrica") lenses.push("africa");
  const frameworks = Object.keys(FRAMEWORKS).filter((k) => FRAMEWORKS[k].test(text));
  const level = CRITICAL.test(head) ? "critical" : HIGH.test(head) ? "high" : "normal";
  return { title: item.title, url: item.url, source: item.source, ts: item.ts, lenses, countries, frameworks, level };
}

export async function buildEsg() {
  const now = Math.floor(Date.now() / 1000);
  const feeds = await Promise.all(ESG_SOURCES.map(readFeed));
  const weekAgo = now - 14 * 86400;
  const items = newest(
    feeds.flat().filter((i) => !i.ts || i.ts > weekAgo),
    8,
    60,
  ).map(classify);

  const map = COUNTRIES.map((c) => ({
    name: c.name,
    lon: c.lon,
    lat: c.lat,
    count: items.filter((i) => i.countries.includes(c.name)).length,
  }))
    .filter((c) => c.count > 0)
    .sort((a, b) => b.count - a.count);
  const frameworks = Object.fromEntries(Object.keys(FRAMEWORKS).map((k) => [k, items.filter((i) => i.frameworks.includes(k)).length]));
  const lenses = Object.fromEntries([...Object.keys(LENSES), "africa"].map((k) => [k, items.filter((i) => i.lenses.includes(k)).length]));
  const sources = new Set(items.map((i) => i.source)).size;
  return { refreshed: items.length ? now : 0, sources, items, map, frameworks, lenses };
}

// ---------------------------------------------------------------------------------------------------------------
// A small per-worker cache: one build at a time, served for `ttl` seconds, and the last good copy kept if a rebuild
// fails, so a publisher outage shows slightly older data instead of an empty page.

export function cached(build, ttl) {
  let value = null;
  let at = 0;
  let pending = null;
  return async () => {
    const now = Date.now();
    if (value && now - at < ttl * 1000) return value;
    pending ??= build()
      .then((v) => {
        value = v;
        at = Date.now();
        return v;
      })
      .finally(() => {
        pending = null;
      });
    try {
      return await pending;
    } catch (err) {
      if (value) return value;
      throw err;
    }
  };
}

export function jsonResponse(body, maxAge) {
  return new Response(JSON.stringify(body), {
    headers: {
      "Content-Type": "application/json; charset=utf-8",
      "Cache-Control": `public, max-age=60, s-maxage=${maxAge}, stale-while-revalidate=${maxAge * 4}`,
      "X-Content-Type-Options": "nosniff",
    },
  });
}
