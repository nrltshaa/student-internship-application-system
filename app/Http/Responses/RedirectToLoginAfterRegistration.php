<?php

namespace App\Http\Responses;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Laravel\Fortify\Contracts\RegisterResponse;

class RedirectToLoginAfterRegistration implements RegisterResponse
{
    public function toResponse($request): RedirectResponse
    {
        Auth::guard(config('fortify.guard', 'web'))->logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        $role = $request->input('role') === 'admin' ? 'admin' : 'student';

        return redirect()
            ->route('login')
            ->with('status', 'Account created successfully. Please log in.')
            ->with('registered_role', $role);
    }
}
