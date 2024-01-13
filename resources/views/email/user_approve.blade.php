@component('mail::message')
# Hello {{ $user->name }}

Your account is approved on {{ config('app.name') }}.
Please click the button below to login.
@component('mail::button', ['url' => route('login')])
    Login
@endcomponent

{{ config('app.name') }}
@endcomponent
