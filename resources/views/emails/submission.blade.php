<!DOCTYPE html>
<html>
<head>
    <title>{{ $mailSubject }}</title>
</head>
<body style="font-family: Arial, sans-serif; color: #333;">
    <h2>{{ $heading }}</h2>
    @foreach ($lines as $line)
        <p style="white-space:pre-line">{{ $line }}</p>
    @endforeach
    <p>{{ __('Cordialement,') }}<br>{{ __('CREDS') }}</p>
</body>
</html>
