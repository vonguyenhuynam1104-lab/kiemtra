<!DOCTYPE html>
<html>
<head>
    <title>Xác nhận đơn hàng</title>
</head>
<body style="font-family: Arial, sans-serif; line-height: 1.6; color: #333; background-color: #f4f4f4; padding: 20px;">
    <div style="max-width: 600px; margin: 0 auto; background: #fff; padding: 20px; border-radius: 10px; box-shadow: 0 0 10px rgba(0,0,0,0.1);">
        <h2 style="color: #27ae60; text-align: center;">Cảm ơn bạn đã đặt hàng!</h2>
        <p>Chào <strong>{{ $bill->customer->name }}</strong>,</p>
        <p>Đơn hàng của bạn đã được nhận và đang trong quá trình xử lý. Dưới đây là thông tin chi tiết đơn hàng của bạn:</p>
        
        <div style="background: #f9f9f9; padding: 15px; border-radius: 5px; margin: 20px 0;">
            <p><strong>Mã đơn hàng:</strong> #{{ $bill->id }}</p>
            <p><strong>Ngày đặt:</strong> {{ $bill->date_order }}</p>
            <p><strong>Phí vận chuyển:</strong> {{ number_format($bill->shipping_fee) }} VNĐ</p>
            <p><strong>Tổng tiền:</strong> {{ number_format($bill->total) }} VNĐ</p>
            <p><strong>Hình thức thanh toán:</strong> {{ $bill->payment }}</p>
        </div>

        <h3 style="border-bottom: 2px solid #eee; padding-bottom: 10px;">Chi tiết sản phẩm</h3>
        <table style="width: 100%; border-collapse: collapse;">
            <thead>
                <tr style="background: #f2f2f2;">
                    <th style="padding: 10px; text-align: left;">Sản phẩm</th>
                    <th style="padding: 10px; text-align: center;">Số lượng</th>
                    <th style="padding: 10px; text-align: right;">Giá</th>
                </tr>
            </thead>
            <tbody>
                @foreach($bill->bill_detail as $detail)
                <tr>
                    <td style="padding: 10px; border-bottom: 1px solid #eee;">{{ $detail->product->name }}</td>
                    <td style="padding: 10px; border-bottom: 1px solid #eee; text-align: center;">{{ $detail->quantity }}</td>
                    <td style="padding: 10px; border-bottom: 1px solid #eee; text-align: right;">{{ number_format($detail->unit_price) }} VNĐ</td>
                </tr>
                @endforeach
            </tbody>
        </table>

        <p style="margin-top: 30px;">Chúng tôi sẽ liên hệ với bạn qua số điện thoại <strong>{{ $bill->customer->phone_number }}</strong> để xác nhận đơn hàng.</p>
        
        <hr style="border: 0; border-top: 1px solid #eee; margin: 30px 0;">
        <p style="text-align: center; font-size: 0.8em; color: #777;">&copy; {{ date('Y') }} {{ config('app.name') }}. All rights reserved.</p>
    </div>
</body>
</html>
