<?php

use App\Http\Controllers\AjaxController;
use App\Http\Controllers\Frontend\PageHomeController;
use App\Http\Controllers\Frontend\PageController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\CustomAuthController;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;


/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/
// Route::group(['middleware'=>'sitesetting'],function () {

//     Route::get('/',[PageHomeController::class,'anasayfa'])->name('anasayfa');
//     Route::get('/urunler',[PageController::class,'urunler'])->name('urunler');
//     Route::get('/urun/{slug}',[PageController::class,'urundetay'])->name('urundetay');
//     // Route::get('/urunler/{slug?}',[PageController::class,'urunler'])->name('erkekurunler');
//     // Route::get('/urunler/{slug?}',[PageController::class,'urunler'])->name('kadinurunler');
//     // Route::get('/urunler/{slug?}',[PageController::class,'urunler'])->name('cocukurunler');
//     Route::get('/kadinurunler/{slug?}', [PageController::class, 'urunler'])->name('kadinurunler');
//     Route::get('/erkekurunler/{slug?}', [PageController::class, 'urunler'])->name('erkekurunler');
//     Route::get('/cocukurunler/{slug?}', [PageController::class, 'urunler'])->name('cocukurunler');
//     Route::get('/indirimdekiler', [PageController::class,'indirimdekiurunler'])->name('indirimdekiurunler');



//     Route::get('/hakkimizda',[PageController::class,'hakkimizda'])->name('Hakkimizda');

//     Route::get('/iletisim',[PageController::class,'iletisim'])->name('iletisim');

//     Route::get('/sepet', [CartController::class,'index'])->name('sepet');
//     Route::get('/sepet/form', [CartController::class,'sepetform'])->name('sepet.form');

//     Route::post('/sepet/ekle', [CartController::class,'add'])->name('sepet.add');
//     Route::post('/sepet/remove', [CartController::class,'remove'])->name('sepet.remove');
//     Route::post('/sepet/couponcheck', [CartController::class,'couponcheck'])->name('coupon.check');
//     Route::post('/sepet/newqty', [CartController::class,'newqty'])->name('sepet.newqty');
//    // Route::post('/sepet/save', [CartController::class,'cartSave'])->name('sepet.cartSave');

//     //bilgi alışverişi olacagı için post kullanılıyor
//     Route::get('/iletisim',[PageController::class,'iletisim'])->name('iletisim');
//     Route::post('/iletisim/kaydet', [AjaxController::class, 'iletisimkaydet'])->name('iletisim.kaydet');
//     Route::post('/iletisim/kaydet', [AjaxController::class, 'iletisimkaydet'])->name('iletisim.kaydet');

//     Auth::routes();

//     Route::get('/login',[CustomAuthController::class,'login'])->name('login');

//     Route::get('/logout',[CustomAuthController::class,'logout'])->name('logout');
//     Route::get('/home', [PageHomeController::class,'anasayfa'])->name('anasayfa');
// });

Route::group(['middleware'=>'sitesetting'], function() {

    Route::get('/', [PageHomeController::class,'anasayfa'])->name('anasayfa');

    Route::get('/urunler', [PageController::class,'urunler'])->name('urunler');
    Route::get('/erkek/{slug?}', [PageController::class,'urunler'])->name('erkekurunler');
    Route::get('/kadin/{slug?}', [PageController::class,'urunler'])->name('kadinurunler');
    Route::get('/cocuk/{slug?}', [PageController::class,'urunler'])->name('cocukurunler');
    Route::get('/tumurunler-indirim', [PageController::class,'urunler'])->name('tumurunlerindirim');


    Route::get('/urun/{slug}', [PageController::class,'urundetay'])->name('urundetay');

    Route::get('/hakkimizda',[PageController::class,'hakkimizda'])->name('Hakkimizda');

    Route::get('/iletisim', [PageController::class,'iletisim'])->name('iletisim');

    Route::post('/iletisim/kaydet', [AjaxController::class,'iletisimkaydet'])->name('iletisim.kaydet');

    Route::get('/sepet', [CartController::class,'index'])->name('sepet');
    Route::get('/sepet/form', [CartController::class,'sepetform'])->name('sepet.form');

    Route::post('/sepet/ekle', [CartController::class,'add'])->name('sepet.add');
    Route::post('/sepet/remove', [CartController::class,'remove'])->name('sepet.remove');
    Route::post('/sepet/couponcheck', [CartController::class,'couponcheck'])->name('coupon.check');
    Route::post('/sepet/newqty', [CartController::class,'newqty'])->name('sepet.newqty');
    Route::post('/sepet/save', [CartController::class,'cartSave'])->name('sepet.cartSave');


    Auth::routes();


    Route::get('/cikis', [AjaxController::class,'logout'])->name('cikis');
});
