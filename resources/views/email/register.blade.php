@component('mail::message')
# Hello {{ $name }}

You have successfully register on {{ config('app.name') }}.
Please click the button below to login.
@component('mail::button', ['url' => route('login')])
    Login
@endcomponent

{{ config('app.name') }}
@endcomponent
