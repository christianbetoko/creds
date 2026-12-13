<!DOCTYPE html>
<html>
<head>
    <title>{{ $campaign->subject }}</title>
</head>
<body style="font-family: Arial, sans-serif; color: #333;">
    <h2>{{ $campaign->subject }}</h2>
    <div>{!! str((string) $campaign->body)->sanitizeHtml() !!}</div>
    <hr style="margin-top:30px;border:0;border-top:1px solid #ddd">
    <p style="font-size:12px;color:#666">
        Vous recevez ce message car vous êtes abonné à la newsletter du CREDS.<br>
        <a href="{{ $unsubscribeUrl }}">Se désabonner</a>
    </p>
</body>
</html>
