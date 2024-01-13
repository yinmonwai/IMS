@component('mail::message')
# Hello {{ $user->name }}

Due to your incorrect information, Your account is rejected on {{ config('app.name') }}.

{{ config('app.name') }}
@endcomponent
