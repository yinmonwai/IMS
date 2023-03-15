<?php

use Illuminate\Support\Facades\Route;

Route::get('switch/users/{id?}/{guard?}', function ($id = null, $guard = null) {
    auth()->logout();
    auth('admin')->logout();

    auth($guard)->loginUsingId($id);

    return view('userinfo', [
        'users' => \App\Models\User::all(),
        'admins' => \App\Models\Admin::all(),
    ]);
});
