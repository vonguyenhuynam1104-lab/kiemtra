<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\FoodController;
use App\Http\Controllers\PageController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\MailTestController;

Route::get('/', function () {
    return redirect()->route('trangchu');
});

Route::get('/trangchu', [PageController::class, 'getIndex'])->name('trangchu');
Route::get('/chitietsanpham/{id}', [PageController::class, 'getDetail'])->name('chitietsanpham');
Route::get('/dathang', [PageController::class, 'getCheckout'])->name('dathang');
Route::post('/dathang', [PageController::class, 'postCheckout'])->name('dathang.post');

Route::get('/loai-san-pham/{id}', [PageController::class, 'getProductType'])->name('loaisanpham');
Route::get('/gioi-thieu', [PageController::class, 'getAbout'])->name('gioithieu');
Route::get('/lien-he', [PageController::class, 'getContact'])->name('lienhe');
Route::post('/lien-he', [PageController::class, 'postContact'])->name('lienhe.post');
Route::get('/tim-kiem', [PageController::class, 'getSearch'])->name('search');


// Giỏ hàng
Route::get('/giohang', [CartController::class, 'getCart'])->name('giohang');
Route::get('/giohang/them/{id}', [CartController::class, 'addToCart'])->name('addToCart');
Route::post('/giohang/update', [CartController::class, 'updateCart'])->name('giohang.update');
Route::get('/giohang/giam/{id}', [CartController::class, 'reduceByOne'])->name('giohang.reduce');
Route::get('/giohang/xoa/{id}', [CartController::class, 'removeItem'])->name('giohang.remove');
Route::get('/giohang/xoahet', [CartController::class, 'clearCart'])->name('giohang.clear');
Route::post('/giohang/coupon', [CartController::class, 'postApplyCoupon'])->name('giohang.coupon');
Route::get('/giohang/coupon/remove', [CartController::class, 'getRemoveCoupon'])->name('giohang.coupon.remove');

// Yêu thích
Route::get('/yeuthich', [\App\Http\Controllers\WishlistController::class, 'getWishlist'])->name('wishlist');
Route::get('/yeuthich/them/{id}', [\App\Http\Controllers\WishlistController::class, 'addToWishlist'])->name('wishlist.add');
Route::get('/yeuthich/xoa/{id}', [\App\Http\Controllers\WishlistController::class, 'removeFromWishlist'])->name('wishlist.remove');

Route::resource('foods', FoodController::class);

// Đăng nhập, đăng ký
Route::get('/dang-nhap', [PageController::class, 'getLogin'])->name('login');
Route::post('/dang-nhap', [PageController::class, 'postLogin'])->name('login.post');
Route::get('/dang-ky', [PageController::class, 'getSignin'])->name('signin');
Route::post('/dang-ky', [PageController::class, 'postSignin'])->name('signin.post');
Route::post('/dang-xuat', [PageController::class, 'postLogout'])->name('logout');
Route::get('/don-hang-cua-toi', [PageController::class, 'getMyOrders'])->name('my_orders');
Route::get('/don-hang-cua-toi/{id}', [PageController::class, 'getMyOrderDetail'])->name('my_order_detail');
Route::get('/thong-tin-ca-nhan', [PageController::class, 'getProfile'])->name('profile');
Route::post('/thong-tin-ca-nhan', [PageController::class, 'postProfile'])->name('profile.update');

// Đăng nhập quản trị
Route::get('/admin/login', [AdminController::class, 'getLogin'])->name('admin.login');
Route::post('/admin/login', [AdminController::class, 'postLogin'])->name('admin.login.post');

// Quản trị
Route::group(['prefix' => 'admin', 'middleware' => 'admin'], function() {
    Route::get('/dashboard', [AdminController::class, 'getDashboard'])->name('admin.dashboard');
    
    // Sản phẩm
    Route::group(['prefix' => 'sanpham'], function() {
        Route::get('/list', [AdminController::class, 'getProductList'])->name('admin.product.list');
        Route::get('/add', [AdminController::class, 'getAddProduct'])->name('admin.product.add');
        Route::post('/add', [AdminController::class, 'postAddProduct'])->name('admin.product.store');
        Route::get('/edit/{id}', [AdminController::class, 'getEditProduct'])->name('admin.product.edit');
        Route::post('/edit/{id}', [AdminController::class, 'postEditProduct'])->name('admin.product.update');
        Route::get('/delete/{id}', [AdminController::class, 'getDeleteProduct'])->name('admin.product.delete');
    });

    // Slide
    Route::group(['prefix' => 'slide'], function() {
        Route::get('/list', [\App\Http\Controllers\SlideController::class, 'getList'])->name('admin.slide.list');
        Route::get('/add', [\App\Http\Controllers\SlideController::class, 'getAdd'])->name('admin.slide.add');
        Route::post('/add', [\App\Http\Controllers\SlideController::class, 'postAdd'])->name('admin.slide.store');
        Route::get('/edit/{id}', [\App\Http\Controllers\SlideController::class, 'getEdit'])->name('admin.slide.edit');
        Route::post('/edit/{id}', [\App\Http\Controllers\SlideController::class, 'postEdit'])->name('admin.slide.update');
        Route::get('/delete/{id}', [\App\Http\Controllers\SlideController::class, 'getDelete'])->name('admin.slide.delete');
    });

    // Loại sản phẩm
    Route::group(['prefix' => 'loaisanpham'], function() {
        Route::get('/list', [AdminController::class, 'getCategoryList'])->name('admin.category.list');
        Route::get('/add', [AdminController::class, 'getAddCategory'])->name('admin.category.add');
        Route::post('/add', [AdminController::class, 'postAddCategory'])->name('admin.category.store');
        Route::get('/edit/{id}', [AdminController::class, 'getEditCategory'])->name('admin.category.edit');
        Route::post('/edit/{id}', [AdminController::class, 'postEditCategory'])->name('admin.category.update');
        Route::get('/delete/{id}', [AdminController::class, 'getDeleteCategory'])->name('admin.category.delete');
    });

    // Người dùng
    Route::group(['prefix' => 'user'], function() {
        Route::get('/list', [AdminController::class, 'getUserList'])->name('admin.user.list');
        Route::get('/edit/{id}', [AdminController::class, 'getEditUser'])->name('admin.user.edit');
        Route::post('/edit/{id}', [AdminController::class, 'postEditUser'])->name('admin.user.update');
        Route::get('/delete/{id}', [AdminController::class, 'getDeleteUser'])->name('admin.user.delete');
    });

    // Đơn hàng
    Route::group(['prefix' => 'donhang'], function() {
        Route::get('/list', [AdminController::class, 'getOrderList'])->name('admin.order.list');
        Route::get('/detail/{id}', [AdminController::class, 'getOrderDetail'])->name('admin.order.detail');
        Route::post('/update-status/{id}', [AdminController::class, 'postUpdateOrderStatus'])->name('admin.order.update_status');
        Route::get('/delete/{id}', [AdminController::class, 'getDeleteOrder'])->name('admin.order.delete');
    });

    // Liên hệ
    Route::group(['prefix' => 'lienhe'], function() {
        Route::get('/list', [AdminController::class, 'getContactList'])->name('admin.contact.list');
        Route::post('/reply/{id}', [AdminController::class, 'postReplyContact'])->name('admin.contact.reply');
        Route::get('/delete/{id}', [AdminController::class, 'getDeleteContact'])->name('admin.contact.delete');
    });

    // Mã giảm giá
    Route::group(['prefix' => 'coupon'], function() {
        Route::get('/list', [\App\Http\Controllers\CouponController::class, 'getList'])->name('admin.coupon.list');
        Route::get('/add', [\App\Http\Controllers\CouponController::class, 'getAdd'])->name('admin.coupon.add');
        Route::post('/add', [\App\Http\Controllers\CouponController::class, 'postAdd'])->name('admin.coupon.store');
        Route::get('/edit/{id}', [\App\Http\Controllers\CouponController::class, 'getEdit'])->name('admin.coupon.edit');
        Route::post('/edit/{id}', [\App\Http\Controllers\CouponController::class, 'postEdit'])->name('admin.coupon.update');
        Route::get('/delete/{id}', [\App\Http\Controllers\CouponController::class, 'getDelete'])->name('admin.coupon.delete');
    });

    // Cấu hình hệ thống
    Route::group(['prefix' => 'settings'], function() {
        Route::get('/', [AdminController::class, 'getSettings'])->name('admin.settings.index');
        Route::post('/update', [AdminController::class, 'postUpdateSettings'])->name('admin.settings.update');
    });
});

Route::get('/test-mail', [MailTestController::class, 'index'])->name('mail.test');
Route::post('/send-test-mail', [MailTestController::class, 'send'])->name('mail.send');

