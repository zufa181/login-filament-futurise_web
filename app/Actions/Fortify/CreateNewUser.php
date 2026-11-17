<?php

namespace App\Actions\Fortify;

use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class CreateNewUser implements \Laravel\Fortify\Contracts\CreatesNewUsers
{
    use PasswordValidationRules;

    public function create(array $input): User
    {
        $validated = Validator::make($input, [
            'name' => ['required', 'string', 'max:255'],

            'email' => [
                'required',
                'string',
                'email',
                'max:255',
                Rule::unique(User::class),
            ],

            'phone' => ['nullable', 'string', 'max:20'],

            'password' => $this->passwordRules(),

            'account_type' => [
                'required',
                Rule::in(['pic', 'public']),
            ],

            'pic_category' => [
                'nullable',
                'required_if:account_type,pic',
                'prohibited_unless:account_type,pic',
                Rule::in([
                    'kampus-sekolah',
                    'industri-sponsor',
                    'publikasi',
                    'registrasi-layanan',
                ]),
            ],
        ])->validate();

        $user = User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => Hash::make($validated['password']),
            'account_type' => $validated['account_type'],
            'account_status' => $validated['account_type'] === 'pic'
                ? 'pending_approval'
                : 'active',
            'pic_category' => $validated['account_type'] === 'pic'
                ? $validated['pic_category']
                : null,
        ]);

        // Simpan nomor HP ke tabel people.
        $user->person()->update([
            'phone' => $validated['phone'] ?? null,
        ]);

        return $user;
    }
}
