<?php

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\CartController;
use App\Http\Controllers\Api\OrderController;
use App\Http\Controllers\Api\ProductController;
use App\Http\Controllers\Api\UserController;
use App\Http\Controllers\ShippingAddressController;
use Illuminate\Foundation\Auth\EmailVerificationRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::post('register', [AuthController::class, 'register']);
Route::post('login', [AuthController::class, 'login'])->name('login');
Route::post('forgot-password', [AuthController::class, 'forgotPassword']);
Route::post('reset-password', [AuthController::class, 'resetPassword']);
Route::get('phpinfo', function (){
    phpinfo();
});

Route::get('/email/verify/{id}/{hash}', [AuthController::class, 'verify'])
    ->middleware(['signed'])
    ->name('verification.verify');

//Route::post('/email/resend', [EmailVerificationController::class, 'resend'])
//    ->middleware(['auth:api']) // cần token để gửi lại
//    ->name('verification.send');



Route::middleware('auth:api')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout']);
    Route::post('/refresh', [AuthController::class, 'refresh']);
    Route::post('/change-password', [AuthController::class, 'changePassword']);

    Route::apiResource('users', UserController::class);
    Route::apiResource('categories', \App\Http\Controllers\Api\CategoryController::class)->middleware('throttle:custom-throttle');
    Route::middleware('admin')->group(function () {
        Route::group(['prefix' => 'products'], function () {
            Route::post('', [ProductController::class, 'store']);
            Route::put('', [ProductController::class, 'update']);
            Route::delete('', [ProductController::class, 'destroy']);
        });
    });
    Route::apiResource('products', ProductController::class)->except('store');
    Route::group(['prefix' => 'cart'], function () {
        Route::post('', [CartController::class, 'store']);
        Route::get('', [CartController::class, 'get']);
        Route::delete('/cart-items/', [CartController::class, 'destroy']);
        Route::put('/cart-items/{id}', [CartController::class, 'update']);
    });
    Route::group(['prefix' => 'shipping-addresses'], function () {
        Route::post('', [ShippingAddressController::class, 'store']);
        Route::get('', [ShippingAddressController::class, 'get']);
        Route::put('{id}', [ShippingAddressController::class, 'update']);
        Route::put('{id}/set-as-default', [ShippingAddressController::class, 'setAsDefault']);
        Route::delete('{id}', [ShippingAddressController::class, 'destroy']);
    });
    Route::group(['prefix' => 'orders'], function () {
        Route::post('', [OrderController::class, 'store']);
        Route::put('{id}/cancel', [OrderController::class, 'cancel']);
        Route::get('', [OrderController::class, 'index']);
        Route::get('{id}', [OrderController::class, 'get']);
        Route::get('/stripe/test', [OrderController::class, 'test']);
    });
});



Route::get('/test-mail', function () {
    $user = \App\Models\User::first();
    $user->sendEmailVerificationNotification();
    return 'Email sent!';
});


Route::get('binary-search', function () {
    $x = 9;
    $arr = [1, 4, 2, 3, 0, 6, 9, 10, 11, 12, 13, 14, 15];
    sort($arr);
    // [0,1,2,3,4,5,6,7,9]
    var_dump($arr);
    $left = 0;
    $right = count($arr);
    while ($left < $right) {
        $mid = floor(($left + $right) / 2);
        if ($arr[$mid] == $x) return $mid;

        if ($arr[$mid] > $x) {
            $right = $mid - 1;
        } else {
            $left = $mid + 1;
        }
    }
});

Route::get('selection-sort', function () {
    $arr = [23, 4, 2, 3, 0, 6, 9, 13, 24, 72, 21, 30];
    $n = count($arr);
    for ($i = 0; $i < $n; $i++) {
        $min = $i;
        for ($j = $i + 1; $j < $n; $j++) {
            if ($arr[$j] < $arr[$min]) {
                $min = $j;
            }
        }
        $temp = $arr[$min];
        $arr[$min] = $arr[$i];
        $arr[$i] = $temp;
    }

    return json_encode($arr);
});
