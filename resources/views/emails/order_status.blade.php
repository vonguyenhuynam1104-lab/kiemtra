<!DOCTYPE html>
<html>
<head>
    <title>Cập nhật trạng thái đơn hàng</title>
</head>
<body style="font-family: Arial, sans-serif; line-height: 1.6; color: #333; background-color: #f4f4f4; padding: 20px;">
    <div style="max-width: 600px; margin: 0 auto; background: #fff; padding: 20px; border-radius: 10px; box-shadow: 0 0 10px rgba(0,0,0,0.1);">
        <h2 style="color: #f39c12; text-align: center;">Cập nhật trạng thái đơn hàng</h2>
        <p>Chào <strong>{{ $bill->customer->name }}</strong>,</p>
        <p>Chúng tôi xin thông báo đơn hàng <strong>#{{ $bill->id }}</strong> của bạn đã có thay đổi về trạng thái.</p>
        
        <div style="background: #fff3cd; border: 1px solid #ffeeba; padding: 15px; border-radius: 5px; margin: 20px 0; text-align: center;">
            <p style="margin: 0; font-size: 1.2em;">Trạng thái hiện tại: 
                <strong style="color: #856404;">
                    @if($bill->status == 0) Chờ xử lý
                    @elseif($bill->status == 1) Đã xác nhận
                    @elseif($bill->status == 2) Đang giao hàng
                    @elseif($bill->status == 3) Hoàn thành
                    @elseif($bill->status == 4) Đã hủy
                    @else Đã cập nhật
                    @endif
                </strong>
            </p>
        </div>

        <p>Bạn có thể kiểm tra chi tiết đơn hàng bằng cách nhấn vào nút bên dưới:</p>
        <div style="text-align: center; margin: 30px 0;">
            <a href="{{ route('my_order_detail', $bill->id) }}" style="background: #f39c12; color: #fff; padding: 12px 25px; text-decoration: none; border-radius: 5px; font-weight: bold;">Xem chi tiết đơn hàng</a>
        </div>

        <p>Nếu có bất kỳ thắc mắc nào, vui lòng liên hệ với chúng tôi qua số hotline hoặc phản hồi email này.</p>
        
        <hr style="border: 0; border-top: 1px solid #eee; margin: 30px 0;">
        <p style="text-align: center; font-size: 0.8em; color: #777;">&copy; {{ date('Y') }} {{ config('app.name') }}. All rights reserved.</p>
    </div>
</body>
</html>
