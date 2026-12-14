<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DemoSessionController extends Controller
{
    public function __invoke(Request $request): RedirectResponse
    {
        abort_unless(config('dawra.demo_enabled'), 404);

        $user = User::query()
            ->where('email', config('dawra.demo_email'))
            ->first();

        abort_if($user === null, 404);

        Auth::login($user);
        $request->session()->regenerate();

        return redirect()
            ->route('dashboard')
            ->with('status', __('ui.auth.demo_welcome'));
    }
}
