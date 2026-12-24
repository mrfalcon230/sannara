<?php

namespace App\Support;

use App\Settings\Settings;
use Illuminate\Validation\ValidationException;

/**
 * Applies the admin's blocked / allowed domain lists.
 */
final class DomainGuard
{
    /**
     * @throws ValidationException
     */
    public static function assertDomainAllowed(string $url): void
    {
        $host = strtolower((string) parse_url($url, PHP_URL_HOST));

        if ($host === '') {
            return;
        }

        $settings = app(Settings::class);

        foreach ($settings->lines('sannara.domains.blocked') as $blocked) {
            if ($host === $blocked || str_ends_with($host, '.'.$blocked)) {
                throw ValidationException::withMessages(['url' => 'الموقع ده مش مسموح على سنّارة.']);
            }
        }

        $allowed = $settings->lines('sannara.domains.allowed');

        if ($allowed === []) {
            return;
        }

        foreach ($allowed as $domain) {
            if ($host === $domain || str_ends_with($host, '.'.$domain)) {
                return;
            }
        }

        throw ValidationException::withMessages(['url' => 'الموقع ده مش في القائمة المسموحة.']);
    }
}
