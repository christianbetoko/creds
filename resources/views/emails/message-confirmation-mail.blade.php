<!DOCTYPE html>
<html>
<head>
    <title>{{ __('Confirmation de votre message - CREDS') }}</title>
</head>
<body style="font-family: Arial, sans-serif; color: #333;">
    <h2>{{ __('Bonjour :name,', ['name' => trim($contactMessage->first_name.' '.$contactMessage->last_name)]) }}</h2>
    <p>{{ __('Votre message a bien été reçu et est en cours de traitement.') }}</p>
    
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