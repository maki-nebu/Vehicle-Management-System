<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;

class LocaleController extends Controller
{
    /**
     * Switch the application locale
     *
     * @param string $locale
     * @return \Illuminate\Http\RedirectResponse
     */
    public function switch($locale)
    {
        // Validate locale
        if (!in_array($locale, ['en', 'am'])) {
            abort(400, 'Invalid locale');
        }

        // Store locale in session (supported by both middlewares)
        Session::put('locale', $locale);
        Session::put('lang_code', $locale);

        // Set the locale for this request
        app()->setLocale($locale);

        // Get language name for message
        $languageName = $locale === 'en' ? 'English' : 'አማርኛ';

        // Redirect back with success message
        return redirect()->back()->with('success', __('message.language_switched') . ' ' . $languageName);
    }
}
