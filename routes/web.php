<?php

use App\Http\Controllers\Admin\Admin\AdminController;
use App\Http\Controllers\Admin\Permissions\PermissionController;
use App\Http\Controllers\Admin\Role\RoleController;
use App\Http\Controllers\Admin\Text\TextController;
use App\Http\Controllers\Admin\Text\TextMailController;
use App\Http\Controllers\Admin\Users\UserController;
use App\Http\Controllers\Auth\EmailVerificaionController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/
// Route to verify email
Route::get('verify-email/{guard}', [EmailVerificaionController::class, 'verify'])
    ->name('verification.verify')
    ->where('guard', 'freelancer|web');


// Route::post('email/verification-notification', [EmailVerificaionController::class, 'resend'])
//      ->name('verification.resend')
//      ->middleware(['authguard:'.$guard, 'throttle:6,1'])
//      ->defaults('guard', $guard);


Route::get('con', function (Request $request) {
    $guard = $request->route('guard');
    return view('auth.confirm', compact('guard'));
})->name('confirm');



// dashboard admin routes :
Route::prefix('admin/')->name('admin.')->middleware('auth:admin')->group(function () {
    Route::prefix('texts/{type}/')->controller(TextMailController::class)->name('text.')->group(function () {
        Route::get('/', 'index')->name('index');
        Route::get('/getdata', 'getdata')->name('getdata');
        Route::post('/store', 'store')->name('store');
    });
    

    Route::prefix('permissions/')->controller(PermissionController::class)->name('permission.')->group(function () {
        Route::get('/', 'index')->name('index');
        Route::get('/getdata', 'getdata')->name('getdata');
        Route::post('/store', 'store')->name('store');
        Route::post('/update', 'update')->name('update');
        Route::post('/delete', 'delete')->name('delete');
    });

    Route::prefix('roles/')->controller(RoleController::class)->name('role.')->group(function () {
        Route::get('/', 'index')->name('index');
        Route::get('/getdata', 'getdata')->name('getdata');
        Route::post('/store', 'store')->name('store');
        Route::post('/update', 'update')->name('update');
        Route::post('/delete', 'delete')->name('delete');
    });

    Route::prefix('admins/')->controller(AdminController::class)->name('admin.')->group(function () {
        Route::get('/', 'index')->name('index');
        Route::get('/getdata', 'getdata')->name('getdata');
        Route::post('/store', 'store')->name('store');
        Route::post('/update', 'update')->name('update');
        Route::post('/delete', 'delete')->name('delete');
    });

    Route::prefix('users/')->controller(UserController::class)->name('user.')->group(function () {
        Route::get('/', 'index')->name('index');
        Route::get('/getdata', 'getdata')->name('getdata');
        Route::post('/store', 'store')->name('store');
        Route::post('/update', 'update')->name('update');
        Route::post('/delete', 'delete')->name('delete');
    });
});



// Route::get('/index', function () {
//     return view('auth.forget-password');
// });

/*
// Admin login 

Route::prefix('admin/')->name('admin.')->controller(AuthController::class)->group(function () {
        Route::get('login', 'indexLogin')->name('login')->defaults('guard', 'admin');
        Route::post('login', 'login')->name('login.submit')->defaults('guard', 'admin');
        Route::get('forget-password',  'indexForgetPassword')->name('forget-password')->defaults('guard', 'admin');
        Route::post('forget-password',  'forgetPassword')->name('forget-password.submit')->defaults('guard', 'admin');
        Route::get('reset-password/{token}',  'showResetForm')->name('password.reset')->defaults('guard', 'admin');
        Route::post('reset-password', 'resetPassword')->name('password.update')->defaults('guard', 'admin');
        Route::get('dashboard', 'dashboard')->defaults('guard', 'admin')->middleware('auth:admin')->name('dashboard');
});



// Freelancer login 

Route::prefix('freelancer')->controller(AuthController::class)->name('freelancer.')->group(function () {
        Route::get('login', 'indexLogin')->name('login')->defaults('guard', 'freelancer');
        Route::post('login', 'login')->name('login.submit')->defaults('guard', 'freelancer');
        Route::get('register', 'indexRegister')->name('register')->defaults('guard', 'freelancer');
        Route::post('register', 'register')->name('register.submit')->defaults('guard', 'freelancer');
        
     Route::get('forget-password',  'indexForgetPassword')->name('forget-password')->defaults('guard', 'freelancer');
        Route::post('forget-password',  'forgetPassword')->name('forget-password.submit')->defaults('guard', 'freelancer');
        Route::get('reset-password/{token}',  'showResetForm')->name('password.reset')->defaults('guard', 'freelancer');
        Route::post('reset-password', 'resetPassword')->name('password.update')->defaults('guard', 'freelancer');
        Route::get('dashboard', 'dashboard')->defaults('guard', 'freelancer')->middleware('auth:freelancer')->name('dashboard');
});




// User login
// User Routes
Route::prefix('user')->name('web.')->controller(AuthController::class)->group(function () {
        Route::get('login',  'indexLogin')->name('login')->defaults('guard', 'web');
        Route::post('login', 'login')->name('login.submit')->defaults('guard', 'web');
        Route::get('register',  'indexRegister')->name('web.register')->defaults('guard', 'web');
        Route::post('register',  'register')->name('web.register.submit')->defaults('guard', 'web');
        Route::get('dashboard', 'dashboard')->name('dashboard')->defaults('guard', 'web');
        Route::get('forget-password',  'indexForgetPassword')->name('forget-password')->defaults('guard', 'web');
        Route::post('forget-password',  'forgetPassword')->name('forget-password.submit')->defaults('guard', 'web');
        Route::get('reset-password/{token}',  'showResetForm')->name('password.reset')->defaults('guard', 'web');
        Route::post('reset-password', 'resetPassword')->name('password.update')->defaults('guard', 'web');
        Route::post('reset-password', 'resetPassword')->name('password.update')->defaults('guard', 'web');
  
});
*/
Route::get('confirm', function () {
    return 'تحقق من البريد يا شاطر';
})->name('con');
Route::authGuard('freelancer', 'freelancer', 'freelancer');
Route::authGuard('', 'web', 'web');
Route::authGuard('admin', 'admin', 'admin', ['register' => false]);
