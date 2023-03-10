<?php

use Illuminate\Support\Facades\Route;

Route::get('switch/users', function(){
    return view ('userinfo', [
        'users' => \App\Models\User::all(),
        'admins' => \App\Models\Admin::all(),
    ]);
});

Route::get('switch/users/{id}', function($id){
    auth()->loginUsingId($id);
    return back();
});

Route::get('switch/admins/{id}', function($id){
    auth('admin')->loginUsingId($id);
    return back();
});

?>
