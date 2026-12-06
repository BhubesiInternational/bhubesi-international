<?php
// Plain-text email through authenticated SMTP (recommended on Afrihost) or PHP's mail(). A failed email is logged
// and reported as false; it never stops the request that sent it.
//
// Transports (config mail.transport): 'smtp', 'mail', or 'log' (development: writes to storage/logs/mail.log).

declare(strict_types=1);

function send_mail(string|array $to, string $subject, string $body, ?string $replyTo = null): bool
{
    $recipients = array_values(array_filter(array_map('trim', (array) $to), 'is_valid_email'));
    if (!$recipients) return false;

    $fromEmail = (string) config('mail.from_email');
    $fromName = (string) config('mail.from_name', 'Tshusumetso');
    $clean = fn(string $v) => trim(str_replace(["\r", "\n"], '', $v));
    $domain = substr(strrchr($fromEmail, '@') ?: '@localhost', 1);

    $headers = [
        'Date' => date('r'),
        'From' => mail_encode($clean($fromName)) . ' <' . $clean($fromEmail) . '>',
        'To' => implode(', ', array_map($clean, $recipients)),
        'Subject' => mail_encode($clean($subject)),
        'Message-ID' => '<' . bin2hex(random_bytes(12)) . '@' . $domain . '>',
        'MIME-Version' => '1.0',
        'Content-Type' => 'text/plain; charset=UTF-8',
        'Content-Transfer-Encoding' => 'base64',
    ];
    if ($replyTo && is_valid_email($replyTo)) $headers['Reply-To'] = $clean($replyTo);

    $body = str_replace(["\r\n", "\r"], "\n", $body) . "\n\n--\nTshusumetso · " . site_url() . "\n";
    $encoded = rtrim(chunk_split(base64_encode($body), 76, "\r\n"));

    try {
        return match ((string) config('mail.transport', 'mail')) {
            'smtp' => smtp_send($recipients, $headers, $encoded),
            'log' => mail_log($headers, $body),
            default => php_mail_send($recipients, $headers, $encoded),
        };
    } catch (Throwable $e) {
        error_log('Email to ' . implode(',', $recipients) . ' failed: ' . $e->getMessage());
        return false;
    }
}

function mail_encode(string $text): string
{
    return preg_match('/[^\x20-\x7E]/', $text) ? '=?UTF-8?B?' . base64_encode($text) . '?=' : $text;
}

function mail_log(array $headers, string $body): bool
{
    $entry = '';
    foreach ($headers as $k => $v) $entry .= "{$k}: {$v}\n";
    file_put_contents(STORAGE . '/logs/mail.log', $entry . "\n" . $body . "\n" . str_repeat('=', 60) . "\n", FILE_APPEND | LOCK_EX);
    return true;
}

function php_mail_send(array $recipients, array $headers, string $encoded): bool
{
    $to = $headers['To'];
    $subject = $headers['Subject'];
    unset($headers['To'], $headers['Subject']);
    $lines = [];
    foreach ($headers as $k => $v) $lines[] = "{$k}: {$v}";
    $from = (string) config('mail.from_email');
    return mail($to, $subject, $encoded, implode("\r\n", $lines), '-f' . $from);
}

function smtp_send(array $recipients, array $headers, string $encoded): bool
{
    $host = (string) config('mail.smtp_host');
    $port = (int) config('mail.smtp_port', 465);
    $enc = (string) config('mail.smtp_encryption', 'ssl');
    $remote = ($enc === 'ssl' ? 'ssl://' : 'tcp://') . $host . ':' . $port;
    $context = stream_context_create(['ssl' => ['verify_peer' => true, 'verify_peer_name' => true, 'peer_name' => $host]]);
    $fp = @stream_socket_client($remote, $errno, $errstr, 15, STREAM_CLIENT_CONNECT, $context);
    if (!$fp) throw new RuntimeException("SMTP connect to {$host}:{$port} failed: {$errstr}");
    stream_set_timeout($fp, 20);

    $read = function () use ($fp): array {
        $text = '';
        while (($line = fgets($fp, 1024)) !== false) {
            $text .= $line;
            if (strlen($line) < 4 || $line[3] === ' ') break;
        }
        return [(int) substr($text, 0, 3), $text];
    };
    $cmd = function (string $line, array $expect, string $label = '') use ($fp, $read): string {
        fwrite($fp, $line . "\r\n");
        [$code, $text] = $read();
        if (!in_array($code, $expect, true)) {
            throw new RuntimeException('SMTP ' . ($label ?: $line) . ' answered: ' . trim($text));
        }
        return $text;
    };

    try {
        [$code, $greeting] = $read();
        if ($code !== 220) throw new RuntimeException('SMTP greeting: ' . trim($greeting));
        $ehloHost = parse_url(site_url(), PHP_URL_HOST) ?: 'localhost';
        $cmd("EHLO {$ehloHost}", [250]);
        if ($enc === 'tls') {
            $cmd('STARTTLS', [220]);
            if (!stream_socket_enable_crypto($fp, true, STREAM_CRYPTO_METHOD_TLSv1_2_CLIENT | STREAM_CRYPTO_METHOD_TLSv1_3_CLIENT)) {
                throw new RuntimeException('SMTP STARTTLS failed');
            }
            $cmd("EHLO {$ehloHost}", [250]);
        }
        $user = (string) config('mail.smtp_user');
        if ($user !== '') {
            $cmd('AUTH LOGIN', [334]);
            $cmd(base64_encode($user), [334], 'username');
            $cmd(base64_encode((string) config('mail.smtp_pass')), [235], 'password');
        }
        $cmd('MAIL FROM:<' . config('mail.from_email') . '>', [250]);
        foreach ($recipients as $r) $cmd("RCPT TO:<{$r}>", [250, 251]);
        $cmd('DATA', [354]);
        $data = '';
        foreach ($headers as $k => $v) $data .= "{$k}: {$v}\r\n";
        $data .= "\r\n" . $encoded . "\r\n.";
        $cmd($data, [250], 'message body');
        $cmd('QUIT', [221]);
        return true;
    } finally {
        fclose($fp);
    }
}
