<?php

namespace App\Http\Controllers;

use App\Http\Middleware\SetLocale;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class LocaleController extends Controller
{
    public function __invoke(Request $request, string $locale): RedirectResponse
    {
        if (! in_array($locale, SetLocale::SUPPORTED_LOCALES, true)) {
            $locale = SetLocale::DEFAULT_LOCALE;
        }

        $request->session()->put('locale', $locale);

        $redirectTo = url()->previous();
        if (! $redirectTo || str_contains($redirectTo, '/locale/')) {
            $redirectTo = route('home');
        }

        return redirect($redirectTo)
            ->withCookie(cookie(SetLocale::COOKIE_NAME, $locale, 60 * 24 * 365))
            ->header('Cache-Control', 'no-store, no-cache, must-revalidate');
    }
}
