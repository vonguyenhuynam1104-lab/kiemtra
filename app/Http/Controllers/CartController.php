<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;

class CartController extends Controller
{
    // Xem trang giỏ hàng
    public function getCart(){
        $cart = session('cart', []);
        $totalQty = 0;
        $totalPrice = 0;
        foreach($cart as $item){
            $totalQty += $item['qty'];
            $totalPrice += $item['price'];
        }
        return view('banhang.cart', compact('cart', 'totalQty', 'totalPrice'));
    }

    // Thêm sản phẩm vào giỏ
    public function addToCart(Request $req){
        $id = $req->id;
        $product = Product::find($id);
        if(!$product){
            return redirect()->back()->with('error', 'Sản phẩm không tồn tại!');
        }

        $cart = session('cart', []);

        if(isset($cart[$id])){
            $cart[$id]['qty']++;
            $cart[$id]['price'] = $cart[$id]['qty'] * $cart[$id]['unit_price'];
        } else {
            $cart[$id] = [
                'name'       => $product->name,
                'image'      => $product->image,
                'unit_price' => $product->unit_price,
                'qty'        => 1,
                'price'      => $product->unit_price,
            ];
        }

        session()->put('cart', $cart);
        return redirect()->back()->with('success', 'Đã thêm "' . $product->name . '" vào giỏ hàng!');
    }

    // Giảm 1 sản phẩm
    public function reduceByOne($id){
        $cart = session('cart', []);
        if(!isset($cart[$id])){
            return redirect()->route('giohang');
        }

        $cart[$id]['qty']--;
        $cart[$id]['price'] = $cart[$id]['qty'] * $cart[$id]['unit_price'];

        if($cart[$id]['qty'] <= 0){
            unset($cart[$id]);
        }

        session()->put('cart', $cart);
        return redirect()->route('giohang');
    }

    // Xóa toàn bộ 1 mặt hàng
    public function removeItem($id){
        $cart = session('cart', []);
        if(isset($cart[$id])){
            unset($cart[$id]);
        }
        session()->put('cart', $cart);
        return redirect()->route('giohang');
    }

    // Xoá toàn bộ giỏ hàng
    public function clearCart(){
        session()->forget('cart');
        return redirect()->route('giohang');
    }

    // Cập nhật giỏ hàng
    public function postApplyCoupon(Request $req){
        $code = $req->coupon_code;
        $coupon = \App\Models\Coupon::where('code', $code)
            ->where('status', 1)
            ->where(function($query) {
                $query->whereNull('expiry_date')
                      ->orWhere('expiry_date', '>=', date('Y-m-d'));
            })
            ->first();

        if(!$coupon){
            return redirect()->back()->with('error', 'Mã giảm giá không hợp lệ hoặc đã hết hạn');
        }

        if($coupon->quantity <= 0){
            return redirect()->back()->with('error', 'Mã giảm giá đã hết lượt sử dụng');
        }

        session(['coupon' => [
            'code' => $coupon->code,
            'type' => $coupon->type,
            'value' => $coupon->value
        ]]);

        return redirect()->back()->with('success', 'Áp dụng mã giảm giá thành công');
    }

    public function getRemoveCoupon(){
        session()->forget('coupon');
        return redirect()->back()->with('success', 'Đã xóa mã giảm giá');
    }

    public function updateCart(Request $req){
        $cart = session('cart', []);
        $qtys = $req->qty; // Array of qtys indexed by product id

        if($qtys){
            foreach($qtys as $id => $qty){
                if(isset($cart[$id])){
                    if($qty <= 0){
                        unset($cart[$id]);
                    } else {
                        $cart[$id]['qty'] = $qty;
                        $cart[$id]['price'] = $qty * $cart[$id]['unit_price'];
                    }
                }
            }
            session()->put('cart', $cart);
        }

        return redirect()->route('giohang')->with('success', 'Đã cập nhật giỏ hàng!');
    }
}
