<!DOCTYPE html>
<html>
<head>
    <style>
        body { font-family: 'Inter', sans-serif; line-height: 1.6; color: #1e293b; }
        .container { max-width: 600px; margin: 0 auto; padding: 20px; border: 1px solid #e2e8f0; border-radius: 12px; }
        .header { text-align: center; margin-bottom: 30px; }
        .logo { font-size: 24px; font-weight: bold; color: #1e293b; text-decoration: none; }
        .logo span { color: #2563eb; }
        .content { background: #f8fafc; padding: 20px; rounded-lg: 8px; }
        .reply-box { margin-top: 20px; border-left: 4px solid #2563eb; padding-left: 15px; font-style: italic; color: #334155; }
        .footer { text-align: center; margin-top: 30px; font-size: 12px; color: #64748b; }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <a href="#" class="logo">MODERN<span>SHOP</span></a>
        </div>
        <p>Xin chào <strong>{{ $contact->name }}</strong>,</p>
        <p>Cảm ơn bạn đã liên hệ với chúng tôi. Đây là phản hồi từ đội ngũ quản trị về tin nhắn của bạn:</p>
        
        <div class="content">
            <p><strong>Nội dung bạn gửi:</strong></p>
            <p>"{{ $contact->message }}"</p>
            
            <p><strong>Phản hồi từ chúng tôi:</strong></p>
            <div class="reply-box">
                {!! nl2br(e($contact->reply)) !!}
            </div>
        </div>

        <p>Nếu bạn có bất kỳ câu hỏi nào khác, vui lòng phản hồi lại email này.</p>
        
        <div class="footer">
            <p>&copy; {{ date('Y') }} MODERNSHOP. All rights reserved.</p>
            <p>90-92 Lê Thị Riêng, Quận 1, TP. HCM</p>
        </div>
    </div>
</body>
</html>
