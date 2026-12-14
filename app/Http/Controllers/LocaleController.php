<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class LocaleController extends Controller
{
    public function __invoke(Request $request, string $locale): RedirectResponse
    {
        abort_unless(in_array($locale, config('dawra.supported_locales'), true), 404);

        $request->session()->put('locale', $locale);

        if ($request->user() !== null) {
            $request->user()->update(['locale' => $locale]);
        }

        return back();
    }
}
