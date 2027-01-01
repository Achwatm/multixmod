<?php

namespace App\Http\Controllers;

use App\Support\TenantIcon;
use Illuminate\Http\Response;

/**
 * Serves tenant icons on every domain, without a session or database query. The file name holds a hash of the
 * content, so browsers may cache it for good.
 */
class TenantIconController extends Controller
{
    public function __invoke(string $tenant, string $file): Response
    {
        $svg = TenantIcon::content("tenants/{$tenant}/{$file}") ?? abort(404);

        return response($svg, 200, [
            'Content-Type' => 'image/svg+xml',
            'Cache-Control' => 'public, max-age=31536000, immutable',
            'Content-Security-Policy' => "default-src 'none'; style-src 'unsafe-inline'; sandbox",
            'X-Content-Type-Options' => 'nosniff',
        ]);
    }
}
