<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Session;
use Symfony\Component\HttpFoundation\Response;

class SetLocale
{
    /** Menetapkan bahasa aktif aplikasi dari sesi, cookie, atau parameter request. */
    public function handle(Request $request, Closure $next): Response
    {
        $supportedLocales = ['id', 'en'];

        // Cek parameter query ?lang=id|en terlebih dahulu
        $requestedLocale = $request->query('lang');
        if ($requestedLocale && in_array($requestedLocale, $supportedLocales, true)) {
            $locale = $requestedLocale;
        } else {
            // Ambil dari session atau cookie atau default 'id'
            $locale = Session::get('locale')
                ?? $request->cookie('locale')
                ?? 'id';
        }

        if (!in_array($locale, $supportedLocales, true)) {
            $locale = 'id';
        }

        App::setLocale($locale);
        Session::put('locale', $locale);

        $response = $next($request);

        // Pertahankan cookie locale selama 1 tahun agar konsisten saat refresh
        if (method_exists($response, 'withCookie')) {
            $response->withCookie(cookie('locale', $locale, 60 * 24 * 365, null, null, false, false));
        }

        return $response;
    }
}

