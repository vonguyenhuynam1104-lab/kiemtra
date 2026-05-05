<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Coupon;

class CouponController extends Controller
{
    public function getList()
    {
        $coupons = Coupon::paginate(10);
        return view('admin.coupon.list', compact('coupons'));
    }

    public function getAdd()
    {
        return view('admin.coupon.add');
    }

    public function postAdd(Request $req)
    {
        $req->validate([
            'code' => 'required|unique:coupons',
            'type' => 'required',
            'value' => 'required|numeric',
            'quantity' => 'required|numeric',
        ]);

        Coupon::create($req->all());
        return redirect()->route('admin.coupon.list')->with('success', 'Thêm mã giảm giá thành công');
    }

    public function getEdit($id)
    {
        $coupon = Coupon::findOrFail($id);
        return view('admin.coupon.edit', compact('coupon'));
    }

    public function postEdit(Request $req, $id)
    {
        $req->validate([
            'code' => 'required|unique:coupons,code,'.$id,
            'type' => 'required',
            'value' => 'required|numeric',
            'quantity' => 'required|numeric',
        ]);

        $coupon = Coupon::findOrFail($id);
        $coupon->update($req->all());
        return redirect()->route('admin.coupon.list')->with('success', 'Cập nhật mã giảm giá thành công');
    }

    public function getDelete($id)
    {
        $coupon = Coupon::findOrFail($id);
        $coupon->delete();
        return redirect()->back()->with('success', 'Xóa mã giảm giá thành công');
    }
}
