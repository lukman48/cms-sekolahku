<?php

namespace App\Filters;

use CodeIgniter\Filters\SecureHeaders as BaseSecureHeaders;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;

/**
 * Framework secure headers (X-Frame-Options, X-Content-Type-Options,
 * X-Download-Options, X-Permitted-Cross-Domain-Policies, Referrer-Policy) plus
 * a Content-Security-Policy, which the framework filter does not ship because
 * it is application-specific.
 *
 * The policy describes what the views actually load:
 *  - admin UI: Tabler 1.8 and Quill 2 from cdn.jsdelivr.net (including the
 *    Tabler Icons webfont), Font Awesome from cdnjs.cloudflare.com;
 *  - inline <script> blocks (templated with PHP values), ~300 inline style=""
 *    attributes and a few inline event handlers — hence 'unsafe-inline' in
 *    script-src/style-src. Dropping it requires moving that code to files or
 *    nonces, a separate change;
 *  - editors paste article images from arbitrary https hosts, so img-src/media-src
 *    allow https:.
 */
class SecureHeaders extends BaseSecureHeaders
{
    private const string CSP = "default-src 'self'; "
        . "script-src 'self' 'unsafe-inline' https://cdn.jsdelivr.net https://cdnjs.cloudflare.com; "
        . "style-src 'self' 'unsafe-inline' https://cdn.jsdelivr.net https://cdnjs.cloudflare.com https://fonts.googleapis.com; "
        . "font-src 'self' data: https://fonts.gstatic.com https://cdnjs.cloudflare.com https://cdn.jsdelivr.net; "
        . "img-src 'self' data: https:; "
        . "media-src 'self' https:; "
        . "frame-src 'self' https://www.youtube.com https://www.youtube-nocookie.com https://drive.google.com; "
        . "connect-src 'self'; "
        . "object-src 'none'; "
        . "base-uri 'self'; "
        . "form-action 'self'; "
        . "frame-ancestors 'self';";

    /**
     * @param list<string>|null $arguments
     */
    public function after(RequestInterface $request, ResponseInterface $response, $arguments = null)
    {
        parent::after($request, $response, $arguments);

        // A policy only governs documents rendered by a browser; JSON, XML and
        // file downloads ignore it, so keep those responses clean.
        if (str_contains($response->getHeaderLine('Content-Type'), 'text/html')) {
            $response->setHeader('Content-Security-Policy', self::CSP);
        }

        return $response;
    }
}
