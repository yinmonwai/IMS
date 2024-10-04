<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Controllers\Proposal\Traits\HandleUploads;
use App\Mail\RegisterMail;
use App\Models\PermitEndorsementType;
use App\Models\Profile;
use App\Models\ProfileAttachDescription;
use App\Models\User;
use App\Providers\RouteServiceProvider;
use Illuminate\Foundation\Auth\RegistersUsers;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rules\Password;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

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

    protected $files;
    public function __construct()
    {
        $this->middleware('guest');
        $except = [
            // these files are pulled from other views
            'investment_plan_attach',
            'investment_plan_approved_attach',
            'capital_increase_decrease_attach',
            'loan_permission_attach',
            'reinvest_permission_attach',
            'transferred_foreign_currency_permission_attach',
            'employment_list_attach',
            'appointed_employment_list_attach',
            'increased_employment_list_attach',
            'land_lease_agreement_attach',
            'land_increase_decrease_approve_attach',
            'land_evidence_attach',
            'machinery_list_attach',
            'balance_machinery_list_attach',
            'construction_list_attach',
            'balance_construction_list_attach',
            'production_list_attach',
            'service_list_attach',
            'commencement_date_attach',
            'clarification_no_commencement_attach',
            'raw_list_attach',
            'balance_raw_list_attach',
            'company_extract_attach',

            // these files are excluded as per business req
            'amend_machinery_list_attach',
            'amend_constrction_list_attach',
            'amend_raw_list_attach',
        ];

        $this->files = ProfileAttachDescription::whereNotIn('tag_name', $except)->get()->keyBy('tag_name');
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
        return view('auth.register', [
            'files' => $this->files,
            'permit_types' => $permit_types,
        ]);
    }

    protected function validator(array $data)
    {
        return Validator::make($data, [
            'registration_no' => ['required'],
            'permit_type' => ['required'],
            'permit_no' => [
                                'required',
                                Rule::unique('users')->where(function ($query) {
                                    return $query->where('permit_type', request('permit_type'));
                                }),
                            ],
            'company_name' => ['required'],
            'name' => ['required', 'string', 'max:255'],
            'phone' => ['required', 'regex:/^([0-9\s\-\+\(\)]*)$/', 'min:6'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users'],
            'password' => [
                'required', 'string', 'confirmed',
                Password::min(8)->letters()->numbers()->mixedCase()->symbols(),
            ],
            'permit_attach' => ['required', 'file', 'mimes:jpg,jpeg,png,pdf', 'max:15360'],
            'company_registration_attach' => ['required', 'file', 'mimes:jpg,jpeg,png,pdf', 'max:15360'],
            // 'captcha' => env('CAPTCHA_ENABLED', true) ? 'required|captcha' : '',
        ]);
    }

    // public function reloadCaptcha()
    // {
    //     return captcha_img();
    // }

    /**
     * Create a new user instance after a valid registration.
     *
     * @param  array  $data
     * @return \App\Models\User
     */
    protected function create(array $data)
    {
        $profile_attachments = [
            'permit_attach' => $data['permit_attach'],
            'company_registration_attach' => $data['company_registration_attach']
        ];

        $user_data = array_diff($data, $profile_attachments);
        $user = User::create([...$user_data, 'password' => Hash::make($user_data['password'])]);

        $profile = Profile::create([
            'user_id' => $user->id,
        ]);

        foreach ($profile_attachments as $key => $attach) {
            $path = storage_path('app/upload').'/profile_attach/';
            $name = Str::random(40).'profile_attach'.time().'.'.$attach->getClientOriginalExtension();
            $attach->move($path, $name);
            $attachPath = '/profile_attach/'.$name;
            $fileSize = number_format(File::size($path.$name) / 1048576, 3).' MB';

            $desc = ProfileAttachDescription::where('tag_name', $key)->first();

            if ($desc) {
                $profile->profile_attaches()->create([
                    'FilePath' => $attachPath,
                    'FileSize' => $fileSize,
                    'profile_attach_description_id' => $desc->id,
                ]);
            }
        }

        // Mail::to($user_data['email'])->cc($user_data['secondary_email'])->send(new RegisterMail($user_data));
        return $user;
    }
}
