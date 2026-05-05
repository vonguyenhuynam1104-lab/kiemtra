<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;

class WishlistController extends Controller
{
    public function getWishlist()
    {
        $wishlist = session('wishlist', []);
        return view('banhang.wishlist', compact('wishlist'));
    }

    public function addToWishlist($id)
    {
        $product = Product::find($id);
        if (!$product) {
            return redirect()->back()->with('error', 'Sản phẩm không tồn tại!');
        }

        $wishlist = session('wishlist', []);

        if (!isset($wishlist[$id])) {
            $wishlist[$id] = [
                'name' => $product->name,
                'image' => $product->image,
                'unit_price' => $product->unit_price,
                'promotion_price' => $product->promotion_price,
            ];
            session()->put('wishlist', $wishlist);
            return redirect()->back()->with('success', 'Đã thêm "' . $product->name . '" vào danh sách yêu thích!');
        }

        return redirect()->back()->with('info', 'Sản phẩm đã có trong danh sách yêu thích.');
    }

    public function removeFromWishlist($id)
    {
        $wishlist = session('wishlist', []);
        if (isset($wishlist[$id])) {
            unset($wishlist[$id]);
            session()->put('wishlist', $wishlist);
        }
        return redirect()->back()->with('success', 'Đã xóa sản phẩm khỏi danh sách yêu thích.');
    }
}
