<!DOCTYPE html>
<html>
<head>
    <title>Phản hồi liên hệ</title>
</head>
<body style="font-family: Arial, sans-serif; line-height: 1.6; color: #333; background-color: #f4f4f4; padding: 20px;">
    <div style="max-width: 600px; margin: 0 auto; background: #fff; padding: 20px; border-radius: 10px; box-shadow: 0 0 10px rgba(0,0,0,0.1);">
        <h2 style="color: #9b59b6; text-align: center;">Phản hồi tin nhắn của bạn</h2>
        <p>Chào <strong>{{ $contact->name }}</strong>,</p>
        <p>Chúng tôi đã nhận được tin nhắn liên hệ của bạn với nội dung:</p>
        
        <div style="background: #f8f9fa; padding: 15px; border-left: 4px solid #9b59b6; margin: 20px 0; font-style: italic;">
            "{{ $contact->message }}"
        </div>

        <h3 style="color: #9b59b6;">Phản hồi từ chúng tôi:</h3>
        <div style="background: #fdf2ff; padding: 15px; border-radius: 5px; margin: 20px 0; line-height: 1.8;">
            {!! nl2br(e($contact->reply)) !!}
        </div>

        <p>Hy vọng phản hồi này giải đáp được thắc mắc của bạn. Cảm ơn bạn đã quan tâm đến chúng tôi!</p>
        
        <hr style="border: 0; border-top: 1px solid #eee; margin: 30px 0;">
        <p style="text-align: center; font-size: 0.8em; color: #777;">&copy; {{ date('Y') }} {{ config('app.name') }}. All rights reserved.</p>
    </div>
</body>
</html>
