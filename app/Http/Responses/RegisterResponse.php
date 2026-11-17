<?php

namespace App\Http\Responses;

use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Laravel\Fortify\Contracts\RegisterResponse as RegisterResponseContract;

class RegisterResponse implements RegisterResponseContract
{
    public function toResponse($request): JsonResponse|RedirectResponse
    {
        // Jangan logout setelah registrasi.
        // Pengguna perlu login untuk melakukan verifikasi email.

        if ($request->wantsJson()) {
            return response()->json([
                'message' => 'Registrasi berhasil. Silakan verifikasi email kamu.',
            ], 201);
        }

        return redirect()->route('verification.notice')->with(
            'status',
            'Registrasi berhasil. Silakan periksa email untuk melakukan verifikasi.'
        );
    }
}
