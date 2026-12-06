<?php
// Two-factor sign-in with an authenticator app (RFC 6238: 6 digits, 30-second steps, SHA-1, as every
// authenticator app expects). Secrets are stored encrypted with the app key; recovery codes are stored hashed.

declare(strict_types=1);

const BASE32 = 'ABCDEFGHIJKLMNOPQRSTUVWXYZ234567';

function totp_new_secret(): string
{
    return base32_encode(random_bytes(20));
}

function base32_encode(string $bytes): string
{
    $bits = '';
    foreach (str_split($bytes) as $c) $bits .= str_pad(decbin(ord($c)), 8, '0', STR_PAD_LEFT);
    $out = '';
    foreach (str_split($bits, 5) as $chunk) $out .= BASE32[bindec(str_pad($chunk, 5, '0'))];
    return $out;
}

function base32_decode(string $text): string
{
    $text = strtoupper(preg_replace('/[^A-Za-z2-7]/', '', $text));
    $bits = '';
    foreach (str_split($text) as $c) $bits .= str_pad(decbin(strpos(BASE32, $c)), 5, '0', STR_PAD_LEFT);
    $out = '';
    foreach (str_split($bits, 8) as $byte) if (strlen($byte) === 8) $out .= chr(bindec($byte));
    return $out;
}

function totp_code(string $secret, int $step): string
{
    $hash = hash_hmac('sha1', pack('J', $step), base32_decode($secret), true);
    $offset = ord($hash[19]) & 0x0F;
    $value = ((ord($hash[$offset]) & 0x7F) << 24) | (ord($hash[$offset + 1]) << 16) | (ord($hash[$offset + 2]) << 8) | ord($hash[$offset + 3]);
    return str_pad((string) ($value % 1000000), 6, '0', STR_PAD_LEFT);
}

/**
 * Check a code, allowing one step of clock drift either way. Returns the matched time step, or null.
 * A step at or before $lastStep is refused, so an observed code cannot be used twice.
 */
function totp_verify(string $secret, string $code, ?int $lastStep = null): ?int
{
    $code = preg_replace('/\D/', '', $code);
    if (strlen($code) !== 6) return null;
    $now = intdiv(time(), 30);
    for ($step = $now - 1; $step <= $now + 1; $step++) {
        if ($lastStep !== null && $step <= $lastStep) continue;
        if (hash_equals(totp_code($secret, $step), $code)) return $step;
    }
    return null;
}

function totp_uri(string $secret, string $email): string
{
    $issuer = 'Tshusumetso';
    return 'otpauth://totp/' . rawurlencode($issuer . ':' . $email) . '?secret=' . $secret . '&issuer=' . rawurlencode($issuer) . '&digits=6&period=30';
}

function format_secret(string $secret): string
{
    return trim(chunk_split($secret, 4, ' '));
}

// --- encryption of stored secrets -------------------------------------------------------------------------------

function app_key(): string
{
    $key = (string) config('app_key', '');
    if (strlen($key) < 32) throw new RuntimeException('Set app_key in config.php (at least 32 random characters).');
    return sodium_crypto_generichash($key, '', SODIUM_CRYPTO_SECRETBOX_KEYBYTES);
}

function encrypt_secret(string $plain): string
{
    $nonce = random_bytes(SODIUM_CRYPTO_SECRETBOX_NONCEBYTES);
    return base64_encode($nonce . sodium_crypto_secretbox($plain, $nonce, app_key()));
}

function decrypt_secret(string $stored): ?string
{
    $raw = base64_decode($stored, true);
    if ($raw === false || strlen($raw) <= SODIUM_CRYPTO_SECRETBOX_NONCEBYTES) return null;
    $plain = sodium_crypto_secretbox_open(
        substr($raw, SODIUM_CRYPTO_SECRETBOX_NONCEBYTES),
        substr($raw, 0, SODIUM_CRYPTO_SECRETBOX_NONCEBYTES),
        app_key()
    );
    return $plain === false ? null : $plain;
}

// --- recovery codes ---------------------------------------------------------------------------------------------

/** Ten one-time codes like "K7Q2-M9XD". Returns [plain codes to show once, hashes to store]. */
function new_recovery_codes(): array
{
    $alphabet = 'ABCDEFGHJKLMNPQRSTUVWXYZ23456789';
    $plain = [];
    for ($i = 0; $i < 10; $i++) {
        $c = '';
        for ($j = 0; $j < 8; $j++) $c .= $alphabet[random_int(0, 31)];
        $plain[] = substr($c, 0, 4) . '-' . substr($c, 4);
    }
    return [$plain, array_map('recovery_hash', $plain)];
}

function recovery_hash(string $code): string
{
    return hash_hmac('sha256', strtoupper(preg_replace('/[^A-Za-z0-9]/', '', $code)), app_key());
}
