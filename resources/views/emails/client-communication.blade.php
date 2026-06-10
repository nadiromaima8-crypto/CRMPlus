<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>{{ $communication->subject }}</title>
</head>
<body style="font-family: Arial, sans-serif; line-height: 1.6; color: #333;">
    <p>{!! nl2br(e($communication->body)) !!}</p>
    <hr style="border: none; border-top: 1px solid #eee; margin: 24px 0;">
    <p style="font-size: 12px; color: #888;">Sent via CRMPlus by {{ $communication->author->name }}</p>
</body>
</html>
