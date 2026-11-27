@component('mail::message')
# Kode OTP BookArena

Gunakan kode berikut untuk memverifikasi **{{ $channelLabel }}** Anda:

@component('mail::panel')
<div style="text-align:center;font-size:30px;font-weight:700;letter-spacing:8px;">{{ $code }}</div>
@endcomponent

Kode berlaku selama **{{ $expiresMinutes }} menit**. Jangan bagikan kode ini kepada siapa pun.

Jika Anda tidak meminta kode ini, abaikan email ini.

Terima kasih,<br>
{{ config('app.name') }}
@endcomponent
