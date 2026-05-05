<!DOCTYPE html>
<html>
<head>
    <title>Test Email</title>
</head>
<body style="font-family: Arial, sans-serif; line-height: 1.6; color: #333;">
    <div style="max-width: 600px; margin: 0 auto; padding: 20px; border: 1px solid #ddd; border-radius: 10px;">
        <h2 style="color: #2d3748;">{{ $details['title'] }}</h2>
        <p>This is a test email sent from your Laravel application.</p>
        <div style="background: #f7fafc; padding: 15px; border-radius: 5px; margin: 20px 0;">
            <p><strong>Message:</strong></p>
            <p>{{ $details['body'] }}</p>
        </div>
        <p>Sent at: {{ now()->format('Y-m-d H:i:s') }}</p>
        <hr style="border: 0; border-top: 1px solid #eee;">
        <p style="font-size: 0.8em; color: #718096;">If you didn't expect this email, you can safely ignore it.</p>
    </div>
</body>
</html>
