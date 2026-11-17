<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect()->route('login');
});

Route::middleware(['auth', 'verified', 'account.active'])->group(function () {

    Route::get('/account/pending', function () {
        $user = auth()->user();

        if (
            $user->account_type !== 'pic' ||
            $user->account_status === 'active'
        ) {
            return redirect()->route('dashboard');
        }

        return view('account.pending');
    })->name('account.pending');

    Route::get('/dashboard', function () {
        $user = auth()->user();

        if (
            $user->account_type === 'pic' &&
            $user->account_status !== 'active'
        ) {
            return redirect()->route('account.pending');
        }

        return view('dashboard');
    })->name('dashboard');

});
