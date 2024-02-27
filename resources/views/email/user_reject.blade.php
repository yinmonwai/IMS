@component('mail::message')
# Hello {{ $user->name }}

{{ $comment }}

Due to your incorrect information, Your account is rejected on {{ config('app.name') }}.

{{ config('app.name') }}
@endcomponent
