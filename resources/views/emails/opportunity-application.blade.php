<!DOCTYPE html>
<html>
<head>
    <title>{{ $forTeam ? 'Nouvelle candidature' : __('Candidature reçue') }} - CREDS</title>
</head>
<body style="font-family: Arial, sans-serif; color: #333;">
    @if ($forTeam)
        <h2>Nouvelle candidature : {{ $application->opportunity?->title }}</h2>
        <p><strong>{{ $application->name }}</strong> ({{ $application->email }}@if ($application->phone), {{ $application->phone }}@endif)</p>
        @if ($application->organisation)<p>Organisation : {{ $application->organisation }}</p>@endif
        @if ($application->message)<p style="white-space:pre-line">{{ $application->message }}</p>@endif
        <p>{{ __('Les pièces jointes sont consultables dans l’administration : Candidatures.') }}</p>
    @else
        <h2>{{ __('Bonjour :name,', ['name' => $application->name]) }}</h2>
        <p>{{ __('Nous avons bien reçu votre candidature pour « :title ».', ['title' => $application->opportunity?->title]) }}</p>
        <p>{{ __('L’équipe du CREDS l’examinera et vous contactera si votre profil est retenu.') }}</p>
        <p>{{ __('Cordialement,') }}<br>{{ __('CREDS') }}</p>
    @endif
</body>
</html>
