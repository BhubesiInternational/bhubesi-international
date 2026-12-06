<?php
// Small input validator. Collects one message per field; the first message is what a visitor sees.

declare(strict_types=1);

final class Validator
{
    /** @var array<string,string> */
    public array $errors = [];

    public function required(string $field, string $value, string $message): self
    {
        if ($value === '') $this->fail($field, $message);
        return $this;
    }

    public function email(string $field, string $value, string $message = 'Please enter a valid email address.'): self
    {
        if ($value !== '' && !is_valid_email($value)) $this->fail($field, $message);
        return $this;
    }

    public function in(string $field, string $value, array $allowed, string $message): self
    {
        if (!in_array($value, $allowed, true)) $this->fail($field, $message);
        return $this;
    }

    public function check(string $field, bool $ok, string $message): self
    {
        if (!$ok) $this->fail($field, $message);
        return $this;
    }

    public function fail(string $field, string $message): void
    {
        $this->errors[$field] ??= $message;
    }

    public function ok(): bool
    {
        return !$this->errors;
    }

    public function first(): string
    {
        return $this->errors ? (string) reset($this->errors) : '';
    }
}

function is_valid_email(string $value): bool
{
    return strlen($value) <= 160 && filter_var($value, FILTER_VALIDATE_EMAIL) !== false;
}

function normalise_email(string $value): string
{
    return strtolower(trim($value));
}

/** Passwords: at least 10 characters, and not one of the obvious ones. */
function password_problem(string $password): ?string
{
    if (mb_strlen($password) < 10) return 'Use at least 10 characters for your password.';
    if (mb_strlen($password) > 200) return 'That password is too long.';
    $common = ['password12', 'password123', '1234567890', 'qwertyuiop', 'tshusumetso', 'letmein123', 'welcome123'];
    if (in_array(strtolower($password), $common, true)) return 'That password is too easy to guess. Choose another.';
    return null;
}
