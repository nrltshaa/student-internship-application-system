<?php

namespace App\Http\Responses;

use Inertia\Inertia;
use Laravel\Fortify\Contracts\LoginResponse;

class RoleLoginResponse implements LoginResponse
{
    public function toResponse($request)
    {
        $url = $request->user()->role === 'admin'
            ? route('admin.dashboard')
            : route('internship.index');

        return Inertia::location($url);
    }
}
