<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Session;
use Symfony\Component\HttpFoundation\Response;

class SetLocale
{
    public function handle(Request $request, Closure $next): Response
    {
        $supported = ['fr', 'en'];
        $locale = Session::get('locale', config('app.locale', 'fr'));

        if ($request->user() && Schema::hasColumn('users', 'locale') && $request->user()->locale) {
            $locale = $request->user()->locale;
        }

        if (! in_array($locale, $supported, true)) {
            $locale = config('app.fallback_locale', 'fr');
        }

        App::setLocale($locale);

        return $next($request);
    }
}