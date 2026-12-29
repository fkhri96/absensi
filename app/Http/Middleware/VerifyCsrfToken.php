<?php

namespace App\Http\Middleware;

use Illuminate\Foundation\Http\Middleware\VerifyCsrfToken as Middleware;

class VerifyCsrfToken extends Middleware
{
    /**
     * The URIs that should be excluded from CSRF verification.
     *
     * @var array<int, string>
     */
    protected $except = [
        // Token basi tidak boleh menggagalkan logout. Cookie sesi SameSite=Lax
        // sudah mencegah situs lain mengirim logout atas nama pengguna.
        'logout',
    ];
}
