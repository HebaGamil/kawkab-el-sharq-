<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\ProductController;
use App\Http\Controllers\Admin\TableController;
use App\Http\Controllers\Admin\OrderController;
use App\Http\Controllers\Admin\IngredientController;
use App\Http\Controllers\Admin\ExpenseController;
use App\Http\Controllers\Admin\ReportsController;
use App\Http\Controllers\CustomerOrderController;
use Illuminate\Support\Facades\Route;


/*
|--------------------------------------------------------------------------
| الصفحة الرئيسية - اختيار نوع المستخدم
|--------------------------------------------------------------------------
*/

Route::get('/', function () {
    return view('welcome');
})->name('home');


/*
|--------------------------------------------------------------------------
| الصفحة التعريفية عن كوكب الشرق
|--------------------------------------------------------------------------
*/

Route::get('/about', function () {
    return view('about');
})->name('about');


/*
|--------------------------------------------------------------------------
| طلب العميل العادي
|--------------------------------------------------------------------------
| العميل لا يحتاج إلى تسجيل الدخول
|--------------------------------------------------------------------------
*/

Route::get('/order', [CustomerOrderController::class, 'create'])
    ->name('customer.order');

Route::post('/order', [CustomerOrderController::class, 'store'])
    ->name('customer.order.store');

Route::get('/order/{order}/track', [CustomerOrderController::class, 'track'])
    ->name('customer.order.track');


/*
|--------------------------------------------------------------------------
| لوحة تحكم المدير Admin
|--------------------------------------------------------------------------
| جميع صفحات الإدارة تحتاج:
| 1. تسجيل الدخول
| 2. تأكيد الحساب
| 3. أن يكون المستخدم Admin
|--------------------------------------------------------------------------
*/

Route::middleware(['auth', 'verified', 'admin'])->group(function () {

    /*
    |--------------------------------------------------------------------------
    | لوحة التحكم
    |--------------------------------------------------------------------------
    */

    Route::get('/dashboard', [DashboardController::class, 'index'])
        ->name('dashboard');


    /*
    |--------------------------------------------------------------------------
    | إدارة التصنيفات
    |--------------------------------------------------------------------------
    */

    Route::resource('categories', CategoryController::class)
        ->names('admin.categories');


    /*
    |--------------------------------------------------------------------------
    | إدارة المنتجات
    |--------------------------------------------------------------------------
    */

    Route::resource('products', ProductController::class)
        ->names('admin.products');


    /*
    |--------------------------------------------------------------------------
    | إدارة الطاولات
    |--------------------------------------------------------------------------
    */

    // إكمال الطلب الحالي للطاولة
    Route::post('/tables/{table}/complete-order', [TableController::class, 'completeOrder'])
        ->name('admin.tables.complete-order');

    Route::resource('tables', TableController::class)
        ->names('admin.tables');


    /*
    |--------------------------------------------------------------------------
    | إدارة الطلبات
    |--------------------------------------------------------------------------
    */

    Route::resource('orders', OrderController::class)
        ->names('admin.orders');


    /*
    |--------------------------------------------------------------------------
    | إدارة المخزون والمكونات
    |--------------------------------------------------------------------------
    */

    Route::resource('ingredients', IngredientController::class)
        ->names('admin.ingredients');


    /*
    |--------------------------------------------------------------------------
    | إدارة المصروفات
    |--------------------------------------------------------------------------
    */

    Route::resource('expenses', ExpenseController::class)
        ->names('admin.expenses');


    /*
    |--------------------------------------------------------------------------
    | الخزينة
    |--------------------------------------------------------------------------
    */

    Route::get('/cashier', [ExpenseController::class, 'cashier'])
        ->name('admin.cashier');


    /*
    |--------------------------------------------------------------------------
    | التقارير
    |--------------------------------------------------------------------------
    */

    Route::get('/reports', [ReportsController::class, 'index'])
        ->name('admin.reports');

});


/*
|--------------------------------------------------------------------------
| الملف الشخصي
|--------------------------------------------------------------------------
| الملف الشخصي متاح فقط للمستخدم المسجل دخوله
|--------------------------------------------------------------------------
*/

Route::middleware('auth')->group(function () {

    Route::get('/profile', [ProfileController::class, 'edit'])
        ->name('profile.edit');

    Route::patch('/profile', [ProfileController::class, 'update'])
        ->name('profile.update');

    Route::delete('/profile', [ProfileController::class, 'destroy'])
        ->name('profile.destroy');
});


/*
|--------------------------------------------------------------------------
| Authentication
|--------------------------------------------------------------------------
*/

require __DIR__.'/auth.php';