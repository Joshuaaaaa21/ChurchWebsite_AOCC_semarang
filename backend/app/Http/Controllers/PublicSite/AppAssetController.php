<?php

namespace App\Http\Controllers\PublicSite;

use App\Http\Controllers\Controller;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class AppAssetController extends Controller
{
    /**
     * Strictly allowlisted repo-tracked static assets served directly from backend/public
     * so shared-hosting deployments (e.g. cPanel public_html) always receive the latest Git-pulled CSS/JS.
     *
     * @var array<string, string>
     */
    private const ALLOWED_ASSETS = [
        'css/aocc.css' => 'text/css; charset=UTF-8',
        'css/admin.css' => 'text/css; charset=UTF-8',
        'js/aocc.js' => 'application/javascript; charset=UTF-8',
        'js/notion-editor.js' => 'application/javascript; charset=UTF-8',
    ];

    public function __invoke(string $path): BinaryFileResponse
    {
        $normalized = ltrim($path, '/');

        if (! array_key_exists($normalized, self::ALLOWED_ASSETS)) {
            abort(404);
        }

        $absolutePath = base_path('public/'.$normalized);

        if (! is_file($absolutePath)) {
            abort(404);
        }

        $response = response()->file($absolutePath, [
            'Content-Type' => self::ALLOWED_ASSETS[$normalized],
            'Cache-Control' => 'public, max-age=31536000, immutable',
        ]);

        $response->setAutoEtag();

        return $response;
    }
}
