<?php

namespace App\Http\Controllers;

use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;

class UserInfoController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index()
    {
        return view('user');
    }

    public function store()
    {
        $validated = request()->validate([
            'name' => ['required', 'string', 'max:255'],
            'phone' => ['required', 'regex:/^([0-9\s\-\+\(\)]*)$/', 'min:6'],
            'email' => ['required', 'string', 'email', 'max:255', Rule::unique('users')->whereNot('id', user()->id)],
            'secondary_email' => ['sometimes', 'nullable', 'string', 'email', 'max:255'],
            'password' => ['sometimes', 'nullable', 'confirmed',
                Password::min(8)->letters()->numbers()->mixedCase()->symbols(), ],
        ]);

        $password = request('password') ? ['password' => Hash::make(request('password'))] : [];

        user()->update(array_merge(Arr::except($validated, 'password'), $password));

        return back()->withInput()->with('message', 'User Information successfully updated.');
    }
}
