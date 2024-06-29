@component('mail::message')
# Hello {{ $user->name }}

{{ $message }}

{{ config('app.name') }}
@endcomponent
