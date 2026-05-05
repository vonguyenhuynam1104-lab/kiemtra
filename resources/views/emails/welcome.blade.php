<!DOCTYPE html>
<html>
<head>
    <title>Chào mừng thành viên mới</title>
</head>
<body style="font-family: Arial, sans-serif; line-height: 1.6; color: #333; background-color: #f4f4f4; padding: 20px;">
    <div style="max-width: 600px; margin: 0 auto; background: #fff; padding: 20px; border-radius: 10px; box-shadow: 0 0 10px rgba(0,0,0,0.1);">
        <h2 style="color: #3498db; text-align: center;">Chào mừng bạn đến với {{ config('app.name') }}!</h2>
        <p>Chào <strong>{{ $user->full_name }}</strong>,</p>
        <p>Chúc mừng bạn đã đăng ký tài khoản thành công tại hệ thống của chúng tôi.</p>
        
        <div style="background: #eaf2f8; padding: 15px; border-radius: 5px; margin: 20px 0;">
            <p><strong>Thông tin tài khoản:</strong></p>
            <p>Email: {{ $user->email }}</p>
            <p>Ngày tham gia: {{ $user->created_at->format('d/m/Y') }}</p>
        </div>

        <p>Bây giờ bạn có thể đăng nhập để trải nghiệm các tính năng tuyệt vời của chúng tôi:</p>
        <div style="text-align: center; margin: 30px 0;">
            <a href="{{ route('login') }}" style="background: #3498db; color: #fff; padding: 12px 25px; text-decoration: none; border-radius: 5px; font-weight: bold;">Đăng nhập ngay</a>
        </div>

        <p>Nếu bạn có bất kỳ câu hỏi nào, vui lòng liên hệ với bộ phận hỗ trợ của chúng tôi.</p>
        
        <hr style="border: 0; border-top: 1px solid #eee; margin: 30px 0;">
        <p style="text-align: center; font-size: 0.8em; color: #777;">&copy; {{ date('Y') }} {{ config('app.name') }}. All rights reserved.</p>
    </div>
</body>
</html>
