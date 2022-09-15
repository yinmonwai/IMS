<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Providers\RouteServiceProvider;
use App\Models\User;
use Illuminate\Foundation\Auth\RegistersUsers;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Auth;
use App\Models\UserCode;
use Illuminate\Validation\Rules\Password;
use App\Models\PermitEndorsementType;

class RegisterController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | Register Controller
    |--------------------------------------------------------------------------
    |
    | This controller handles the registration of new users as well as their
    | validation and creation. By default this controller uses a trait to
    | provide this functionality without requiring any additional code.
    |
    */

    use RegistersUsers;

    /**
     * Where to redirect users after registration.
     *
     * @var string
     */
    protected $redirectTo = RouteServiceProvider::twofa;


    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->middleware('guest');
    }

    /**
     * Get a validator for an incoming registration request.
     *
     * @param  array  $data
     * @return \Illuminate\Contracts\Validation\Validator
     */
     
    public function showRegistrationForm()
    {
        $permit_types = PermitEndorsementType::where('id', '<>', 18)->get();
        return view('auth.register', compact('permit_types'));
    }
    
    protected function validator(array $data)
    {
        return Validator::make($data, [
            'registration_no' => ['required'],
            'permit_type' => ['required'],
            'permit_no' => ['required', 'unique:users,permit_no'],
            'company_name' => ['required'],
            'name' => ['required', 'string', 'max:255'],
            'phone' => ['required','regex:/^([0-9\s\-\+\(\)]*)$/','min:6'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users'],
            'password' => [
                'required', 'string', 'confirmed',
                Password::min(8)->letters()->numbers()->mixedCase()->symbols()
            ],
            'captcha' => 'required|captcha'
        ]);
    }


    public function reloadCaptcha()
    {
        return response()->json(['captcha'=> captcha_img()]);
    }


    /**
     * Create a new user instance after a valid registration.
     *
     * @param  array  $data
     * @return \App\Models\User
     */
    protected function create(array $data)
    {
        // dd($data);
        return User::create([
            'registration_no' => $data['registration_no'],
            'permit_type' => $data['permit_type'],
            'permit_no' => $data['permit_no'],
            'company_name' => $data['company_name'],
            'name' => $data['name'],
            'phone' => $data['phone'],
            'email' => $data['email'],
            'password' => Hash::make($data['password']),
        ]);
    }



}
