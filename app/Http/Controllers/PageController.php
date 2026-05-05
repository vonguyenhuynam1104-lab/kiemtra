<?php

namespace App\Http\Controllers;

use App\Models\Slide;
use App\Models\Product;
use App\Models\TypeProduct;
use App\Models\User;
use App\Models\Customer;
use App\Models\Bill;
use App\Models\BillDetail;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Session;

class PageController extends Controller
{
    public function getIndex(){
        $slide = Slide::all();
        // new = 1 means new product
        $new_product = Product::where('new', 1)->paginate(4, ['*'], 'new_page');
        // promotion_price != 0 means top products/sale
        $sanpham_khuyenmai = Product::where('promotion_price', '<>', 0)->paginate(8, ['*'], 'promo_page');
        $all_product = Product::paginate(8, ['*'], 'all_page');
        
        return view('banhang.index', compact('slide', 'new_product', 'sanpham_khuyenmai', 'all_product'));
    }

    public function getDetail(Request $req){
        $sanpham = Product::where('id', $req->id)->first();
        if(!$sanpham) abort(404);
        $sp_tuongtu = Product::where('id_type', $sanpham->id_type)->where('id', '!=', $sanpham->id)->paginate(3);
        $new_product = Product::where('new', 1)->take(4)->get();
        $best_sellers = Product::where('promotion_price', '<>', 0)->take(4)->get(); // sản phẩm bán chạy = sản phẩm đang khuyến mãi
        
        return view('banhang.product-detail', compact('sanpham', 'sp_tuongtu', 'new_product', 'best_sellers'));
    }

    public function getCheckout(){
        return view('banhang.checkout');
    }

    public function postCheckout(Request $req){
        $cart = Session::get('cart');
        if(!$cart){
            return redirect()->back()->with('error', 'Giỏ hàng trống!');
        }

        $customer = new Customer;
        $customer->name = $req->name;
        $customer->gender = $req->gender;
        $customer->email = $req->email;
        $customer->address = $req->address;
        $customer->phone_number = $req->phone;
        $customer->note = $req->notes ?? '';
        $customer->save();

        $bill = new Bill;
        $bill->id_customer = $customer->id;
        $bill->date_order = date('Y-m-d');
        
        $totalPrice = 0;
        foreach($cart as $item){
            $totalPrice += $item['price'];
        }

        // Apply coupon discount
        $discount = 0;
        if(session('coupon')){
            $cp = session('coupon');
            if($cp['type'] == 'fixed'){
                $discount = $cp['value'];
            } else {
                $discount = ($totalPrice * $cp['value']) / 100;
            }
        }
        $shipping_setting = \App\Models\Setting::where('key', 'shipping_fee')->first();
        $threshold_setting = \App\Models\Setting::where('key', 'free_shipping_threshold')->first();
        
        $fixed_fee = $shipping_setting ? (float)$shipping_setting->value : 30000;
        $threshold = $threshold_setting ? (float)$threshold_setting->value : 500000;

        // Tính phí ship dựa trên định mức
        $shipping_fee = ($totalPrice >= $threshold) ? 0 : $fixed_fee;
        
        $bill->total = ($totalPrice - $discount) + $shipping_fee;
        $bill->payment = $req->payment_method;
        $bill->shipping_fee = $shipping_fee;
        $bill->note = $req->notes ?? '';
        $bill->save();

        // Reduce coupon quantity if used
        if(session('coupon')){
            $coupon = \App\Models\Coupon::where('code', session('coupon')['code'])->first();
            if($coupon){
                $coupon->quantity -= 1;
                $coupon->save();
            }
        }

        foreach ($cart as $id => $item) {
            $bill_detail = new BillDetail;
            $bill_detail->id_bill = $bill->id;
            $bill_detail->id_product = $id;
            $bill_detail->quantity = $item['qty'];
            $bill_detail->unit_price = $item['unit_price'];
            $bill_detail->save();
        }

        Session::forget('cart');
        Session::forget('coupon');

        // Tải đầy đủ thông tin đơn hàng để gửi mail không bị lỗi
        $bill->load('customer', 'bill_detail.product');

        // Gửi email thông báo đặt hàng thành công
        try {
            \Illuminate\Support\Facades\Mail::to($customer->email)->send(new \App\Mail\OrderPlaced($bill));
        } catch (\Throwable $e) {
            \Log::error('Lỗi gửi mail đặt hàng: ' . $e->getMessage());
        }

        return redirect()->route('trangchu')->with('success', 'Đặt hàng thành công! Chúng tôi sẽ liên hệ với bạn sớm.');
    }

    public function getProductType($id){
        $loaisp = TypeProduct::find($id);
        if(!$loaisp) abort(404);
        $products = Product::where('id_type', $id)->paginate(9);
        return view('banhang.product-type', compact('loaisp', 'products'));
    }

    public function getAbout(){
        return view('banhang.about');
    }

    public function getProfile(){
        if(!auth()->check()){
            return redirect()->route('login');
        }
        $user = auth()->user();
        return view('banhang.profile', compact('user'));
    }

    public function postProfile(Request $req){
        $user = \App\Models\User::findOrFail(auth()->user()->id);
        
        $req->validate([
            'full_name' => 'required',
            'phone' => 'nullable|numeric',
        ]);

        $user->full_name = $req->full_name;
        $user->phone = $req->phone;
        $user->address = $req->address;

        if($req->password){
            $req->validate([
                'password' => 'min:6|confirmed',
            ]);
            $user->password = \Hash::make($req->password);
        }

        $user->save();
        return redirect()->back()->with('success', 'Cập nhật thông tin cá nhân thành công');
    }

    public function getContact(){
        return view('banhang.contact');
    }

    public function postContact(Request $req){
        $req->validate([
            'name' => 'required|min:2',
            'email' => 'required|email',
            'message' => 'required|min:10',
        ], [
            'name.required' => 'Vui lòng nhập họ tên.',
            'name.min' => 'Họ tên phải có ít nhất 2 ký tự.',
            'email.required' => 'Vui lòng nhập email.',
            'email.email' => 'Email không hợp lệ.',
            'message.required' => 'Vui lòng nhập nội dung tin nhắn.',
            'message.min' => 'Nội dung phải có ít nhất 10 ký tự.',
        ]);

        $contact = new \App\Models\Contact();
        $contact->name = $req->name;
        $contact->email = $req->email;
        $contact->message = $req->message;
        $contact->status = 0;
        $contact->save();

        return redirect()->back()->with('success', 'Cảm ơn bạn đã liên hệ! Chúng tôi đã nhận được tin nhắn và sẽ phản hồi sớm.');
    }

    public function getLogin(){
        return view('banhang.login');
    }

    public function postLogin(Request $req){
        $req->validate(
            [
                'email'=>'required|email',
                'password'=>'required|min:6|max:20'
            ],
            [
                'email.required'=>'Vui lòng nhập email',
                'email.email'=>'Email không đúng định dạng',
                'password.required'=>'Vui lòng nhập mật khẩu',
                'password.min'=>'Mật khẩu ít nhất 6 kí tự',
                'password.max'=>'Mật khẩu không quá 20 kí tự'
            ]
        );
        $credentials = array('email'=>$req->email,'password'=>$req->password);
        if(Auth::attempt($credentials)){
            return redirect()->route('trangchu')->with(['flag'=>'success','message'=>'Đăng nhập thành công']);
        }
        else{
            return redirect()->back()->with(['flag'=>'danger','message'=>'Đăng nhập không thành công']);
        }
    }

    public function getSignin(){
        return view('banhang.signup');
    }

    public function postSignin(Request $req){
        $req->validate(
            [
                'email'=>'required|email|unique:users,email',
                'password'=>'required|min:6|max:20',
                'fullname'=>'required',
                're_password'=>'required|same:password'
            ],
            [
                'email.required'=>'Vui lòng nhập email',
                'email.email'=>'Email không đúng định dạng',
                'email.unique'=>'Email đã có người sử dụng',
                'password.required'=>'Vui lòng nhập mật khẩu',
                're_password.same'=>'Mật khẩu không giống nhau',
                'password.min'=>'Mật khẩu ít nhất 6 kí tự'
            ]);
        $user = new User();
        $user->full_name = $req->fullname;
        $user->email = $req->email;
        $user->password = Hash::make($req->password);
        $user->save();

        // Gửi email chào mừng thành viên mới
        try {
            \Illuminate\Support\Facades\Mail::to($user->email)->send(new \App\Mail\WelcomeMail($user));
        } catch (\Throwable $e) {
            \Log::error('Lỗi gửi mail chào mừng: ' . $e->getMessage());
        }

        return redirect()->back()->with('success','Tạo tài khoản thành công');
    }

    public function getSearch(Request $req){
        $key = $req->key;
        if(!$key){
            return redirect()->back()->with(['flag'=>'danger','message'=>'Vui lòng nhập từ khóa tìm kiếm']);
        }
        $product = Product::where('name', 'like', '%'.$key.'%')
                            ->orWhere('unit_price', $key)
                            ->paginate(12);
        return view('banhang.search', compact('product', 'key'));
    }

    public function postLogout(){
        Auth::logout();
        return redirect()->route('trangchu');
    }

    public function getMyOrders(){
        if(!Auth::check()){
            return redirect()->route('login')->with(['flag'=>'danger','message'=>'Vui lòng đăng nhập để xem lịch sử đơn hàng']);
        }
        $user_email = Auth::user()->email;
        // Find customers with this email (assuming email is unique across customers or linked to user)
        $customer_ids = Customer::where('email', $user_email)->pluck('id');
        $bills = Bill::whereIn('id_customer', $customer_ids)->orderBy('date_order', 'desc')->get();
        
        return view('banhang.my-orders', compact('bills'));
    }

    public function getMyOrderDetail($id){
        if(!Auth::check()){
            return redirect()->route('login');
        }
        $user_email = Auth::user()->email;
        $customer_ids = Customer::where('email', $user_email)->pluck('id');
        
        $bill = Bill::whereIn('id_customer', $customer_ids)->where('id', $id)->first();
        if(!$bill){
            abort(403, 'Bạn không có quyền xem đơn hàng này');
        }
        
        $bill = Bill::with(['customer', 'bill_detail.product'])->findOrFail($id);
        return view('banhang.my-order-detail', compact('bill'));
    }
}

