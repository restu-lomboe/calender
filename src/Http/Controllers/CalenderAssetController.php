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
        $published = public_path('vendor/calender/calender.css');
        $bundled = __DIR__.'/../../../resources/dist/calender.css';
        $path = is_file($published) ? $published : $bundled;

        abort_unless(is_file($path), 404);

        return response()->file($path, [
            'Content-Type' => 'text/css; charset=utf-8',
            'Cache-Control' => 'public, max-age=86400',
        ]);
    }
}
