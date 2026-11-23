<?php

/*
 * Proxies whose X-Forwarded-For / X-Forwarded-Proto headers are believed.
 *
 * The sites sit behind Cloudflare, so without this every visitor would appear to come from
 * a handful of Cloudflare addresses and share one set of rate limits and download counts.
 * Only Cloudflare's published ranges are trusted, so a visitor who reaches the server
 * directly can't fake their IP with the header.
 *
 * Source: https://www.cloudflare.com/ips/ (checked 2026-11-23). Add more with
 * TRUSTED_PROXIES=ip,ip in .env.
 */
return [
    'proxies' => array_values(array_filter(array_merge([
        '173.245.48.0/20', '103.21.244.0/22', '103.22.200.0/22', '103.31.4.0/22',
        '141.101.64.0/18', '108.162.192.0/18', '190.93.240.0/20', '188.114.96.0/20',
        '197.234.240.0/22', '198.41.128.0/17', '162.158.0.0/15', '104.16.0.0/13',
        '104.24.0.0/14', '172.64.0.0/13', '131.0.72.0/22',
        '2400:cb00::/32', '2606:4700::/32', '2803:f800::/32', '2405:b500::/32',
        '2405:8100::/32', '2a06:98c0::/29', '2c0f:f248::/32',
    ], explode(',', (string) env('TRUSTED_PROXIES', ''))))),
];
