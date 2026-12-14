<?php

namespace App\Http\Responses;

use Laravel\Fortify\Contracts\LoginResponse;
use Inertia\Inertia;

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