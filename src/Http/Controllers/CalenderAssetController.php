<?php

namespace Developerawam\Calender\Http\Controllers;

use Illuminate\Routing\Controller;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class CalenderAssetController extends Controller
{
    /**
     * Serve the package stylesheet.
     *
     * If the consumer published the assets, the published copy is used so it can
     * be customised. Otherwise the bundled copy is streamed directly.
     */
    public function __invoke(): BinaryFileResponse
    {
        $path = static::path();

        abort_unless(is_file($path), 404);

        return response()->file($path, [
            'Content-Type' => 'text/css; charset=utf-8',
            'Cache-Control' => app()->environment('local')
                ? 'no-cache, must-revalidate'
                : 'public, max-age=86400',
        ]);
    }

    /**
     * Cache-busting version for the stylesheet URL.
     */
    public static function version(): string
    {
        $path = static::path();

        return is_file($path) ? (string) filemtime($path) : '1';
    }

    /**
     * Resolve the stylesheet path, preferring a published copy.
     */
    protected static function path(): string
    {
        $published = public_path('vendor/calender/calender.css');
        $bundled = __DIR__.'/../../../resources/dist/calender.css';

        return is_file($published) ? $published : $bundled;
    }
}
