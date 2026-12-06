<!DOCTYPE html>
<html>
<head>
    <title>Message de contact reçu - CREDS</title>
</head>
<body style="font-family: Arial, sans-serif; color: #333;">
    <h2>{{ $contactMessage->first_name }} {{ $contactMessage->last_name }}</h2>
    <p>{{ $contactMessage->message }}</p>
    
</body>
</html>

{{-- <x-mail::message>
# Introduction

The body of your message.

<x-mail::button :url="''">
Button Text
</x-mail::button>

Thanks,<br>
{{ config('app.name') }}
</x-mail::message>
 --}}