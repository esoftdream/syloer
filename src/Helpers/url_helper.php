<?php

/**
 * Mengambil nama domain dari URL atau domain request saat ini.
 *
 * @param string|null $url              URL yang akan diproses.
 * @param bool        $only_main_domain Mengambil root domain tanpa subdomain.
 *
 * @return string|null
 */
if (! function_exists('getDomainName')) {
    function getDomainName(
        ?string $url = null,
        bool $only_main_domain = false
    ): ?string {
        // Ambil domain dari request saat ini.
        if ($url === null || trim($url) === '') {
            $url = $_SERVER['HTTP_HOST']
                ?? $_SERVER['SERVER_NAME']
                ?? gethostname()
                ?: null;

            if ($url === null) {
                return null;
            }
        }

        $url = trim($url);

        // Mendukung URL tanpa protokol.
        if (! preg_match('/^[a-z][a-z0-9+\-.]*:\/\//i', $url)) {
            $url = 'https://' . $url;
        }

        $host = parse_url($url, PHP_URL_HOST);

        if (! is_string($host) || $host === '') {
            return null;
        }

        $host = strtolower(rtrim($host, '.'));

        // Validasi hostname atau IP.
        if (
            filter_var($host, FILTER_VALIDATE_IP) === false
            && filter_var($host, FILTER_VALIDATE_DOMAIN, FILTER_FLAG_HOSTNAME) === false
        ) {
            return null;
        }

        if (! $only_main_domain) {
            return $host;
        }

        // IP dan localhost tidak perlu diproses sebagai root domain.
        if (
            filter_var($host, FILTER_VALIDATE_IP) !== false
            || $host === 'localhost'
        ) {
            return $host;
        }

        $parts = explode('.', $host);

        return count($parts) >= 2
            ? implode('.', array_slice($parts, -2))
            : $host;
    }
}
