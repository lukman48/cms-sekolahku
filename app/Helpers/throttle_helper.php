<?php

/**
 * Throttle key helpers.
 *
 * CI4's cache handlers reject the characters `{}()/\@:` in keys. Raw IP
 * addresses can contain `:` (IPv6, e.g. `::1` or `2001:db8::1`), so building
 * a bucket key straight from `getIPAddress()` throws an
 * InvalidArgumentException and turns every throttled action into an HTTP 500
 * for IPv6 visitors. Hash the address instead: same uniqueness, safe key.
 */
if (!function_exists('throttle_key')) {
    /**
     * Build a cache-safe throttler bucket key.
     *
     * @param string $bucket Logical bucket name, e.g. "login-ip".
     * @param string $ip     Raw client IP (IPv4 or IPv6).
     * @param string $extra  Optional discriminator (e.g. a username) that is
     *                       also hashed so it cannot inject reserved chars.
     */
    function throttle_key(string $bucket, string $ip, string $extra = ''): string
    {
        return $bucket . '-' . md5($ip . '|' . $extra);
    }
}
