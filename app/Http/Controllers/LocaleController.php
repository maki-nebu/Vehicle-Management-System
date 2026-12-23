<?php

namespace App\Http\Controllers;

use App\Services\JsonTranslation;
use Illuminate\Support\Facades\Session;

class LocaleController extends Controller
{
    /**
     * Switch the application locale for every page.
     * A shared cookie is used because admin and company portals
     * keep separate session cookies.
     */
    public function switch($locale)
    {
        if (!in_array($locale, JsonTranslation::supportedLocales(), true)) {
            abort(400, 'Invalid locale');
        }

        Session::put('locale', $locale);
        Session::put('lang_code', $locale);
        app()->setLocale($locale);

        $languageName = $locale === 'en' ? 'English' : 'አማርኛ';

        return redirect()
            ->back()
            ->withCookie(cookie('vms_locale', $locale, 60 * 24 * 365, '/'))
            ->with('success', __('message.language_switched') . ' ' . $languageName);
    }
}
