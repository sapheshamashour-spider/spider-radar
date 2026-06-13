<?php

namespace App\Rules;

use Illuminate\Contracts\Validation\Rule;

class NotDisposableEmail implements Rule
{
    protected array $blockedDomains = [
        'mailinator.com',
        'guerrillamail.com',
        '10minutemail.com',
        'temp-mail.org',
        'tempmail.com',
        'yopmail.com',
        'throwawaymail.com',
        'sharklasers.com',
        'dispostable.com',
        'fakeinbox.com',
        'trashmail.com',
    ];

    public function passes($attribute, $value): bool
    {
        $parts = explode('@', $value);

        if (count($parts) !== 2) {
            return false;
        }

        $domain = strtolower(trim($parts[1]));

        return !in_array($domain, $this->blockedDomains);
    }

    public function message(): string
    {
        return 'Disposable email addresses are not allowed.';
    }
}
