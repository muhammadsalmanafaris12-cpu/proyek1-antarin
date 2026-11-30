<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Driver\DashboardController;
use App\Http\Controllers\Driver\OrderController;
use App\Http\Controllers\Driver\HistoryController;
use App\Http\Controllers\Driver\ProfileController;
use App\Http\Controllers\Driver\WithdrawController;
use App\Http\Controllers\Admin\AdminController;
use App\Http\Controllers\Customer\CustomerController;
use App\Http\Controllers\Restaurant\RestaurantController;
use App\Http\Controllers\LandingController;

/*
|--------------------------------------------------------------------------
| Public Routes
|--------------------------------------------------------------------------
*/
// Landing page – redirects logged‑in users to their dashboard
Route::get('/', [LandingController::class, 'index'])->name('landing');

// Redirect authenticated users to their correct dashboard (fallback)
Route::get('/dashboard-redirect', function () {
    if (!\Illuminate\Support\Facades\Auth::check()) {
        return redirect()->route('login');
    }
    $user = \Illuminate\Support\Facades\Auth::user();
    return redirect()->route($user->dashboardRoute());
})->middleware('auth')->name('dashboard.redirect');

/*
|--------------------------------------------------------------------------
| Auth Routes (Guest Only)
|--------------------------------------------------------------------------
*/
Route::middleware('guest')->group(function () {
    Route::get('/login',    [LoginController::class, 'showLogin'])->name('login');
    Route::post('/login',   [LoginController::class, 'login'])->name('login.post');
    // Register selection page (choose role)
    // Register selection page (choose role)
    Route::get('/register', [LandingController::class, 'showRegisterSelect'])->name('register.select');

    // Register driver form (GET)
    Route::get('/register/driver', [LoginController::class, 'showRegister'])->name('register.driver');

    // Register driver form (POST)
    Route::post('/register/driver', [LoginController::class, 'register'])->name('register.driver.post');

    // Register customer form (GET)
    Route::get('/register/customer', [App\Http\Controllers\Auth\CustomerRegisterController::class, 'showRegister'])->name('register.customer');

    // Register customer form (POST)
    Route::post('/register/customer', [App\Http\Controllers\Auth\CustomerRegisterController::class, 'register'])->name('register.customer.post');
    // Registration form (driver only – will be used after role selection)
    Route::post('/register', [LoginController::class, 'register'])->name('register.post');

    // Forgot & Reset Password
    Route::get('/forgot-password',        [\App\Http\Controllers\Auth\ForgotPasswordController::class, 'showLinkRequestForm'])->name('password.request');
    Route::post('/forgot-password',       [\App\Http\Controllers\Auth\ForgotPasswordController::class, 'sendResetLinkEmail'])->name('password.email');
    Route::get('/reset-password/{token}', [\App\Http\Controllers\Auth\ForgotPasswordController::class, 'showResetForm'])->name('password.reset');
    Route::post('/reset-password',        [\App\Http\Controllers\Auth\ForgotPasswordController::class, 'reset'])->name('password.update');
});

Route::post('/logout', [LoginController::class, 'logout'])->name('logout')->middleware('auth');

/*
|--------------------------------------------------------------------------
| Driver Routes
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'role:driver'])->prefix('driver')->name('driver.')->group(function () {
    Route::get('/dashboard',              [DashboardController::class, 'index'])->name('dashboard');
    Route::post('/top-up',               [DashboardController::class, 'topUp'])->name('top-up');
    Route::post('/toggle-online',        [DashboardController::class, 'toggleOnline'])->name('toggle-online');
    Route::post('/appeal',               [DashboardController::class, 'appeal'])->name('appeal');

    Route::get('/orders/{order}',        [OrderController::class, 'show'])->name('order.detail');
    Route::post('/orders/{order}/take',  [OrderController::class, 'take'])->name('order.take');
    Route::post('/orders/{order}/ignore',[OrderController::class, 'ignore'])->name('order.ignore');
    Route::post('/orders/{order}/status',[OrderController::class, 'updateStatus'])->name('order.status');
    Route::get('/active-order',          [OrderController::class, 'activeOrder'])->name('active-order');

    Route::get('/history',               [HistoryController::class, 'index'])->name('history');

    Route::get('/withdraw',              [WithdrawController::class, 'index'])->name('withdraw');
    Route::post('/withdraw',             [WithdrawController::class, 'store'])->name('withdraw.store');

    Route::get('/profile',               [ProfileController::class, 'index'])->name('profile');
    Route::post('/profile/update',       [ProfileController::class, 'update'])->name('profile.update');
    Route::post('/profile/password',     [ProfileController::class, 'changePassword'])->name('profile.password');
});

/*
|--------------------------------------------------------------------------
| Customer Routes
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'role:customer'])->prefix('customer')->name('customer.')->group(function () {
    Route::get('/home', [CustomerController::class, 'home'])->name('home');
});

/*
|--------------------------------------------------------------------------
| Restaurant Routes
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'role:restaurant'])->prefix('restaurant')->name('restaurant.')->group(function () {
    Route::get('/dashboard', [RestaurantController::class, 'dashboard'])->name('dashboard');
    // Menu management routes
    Route::get('/menu', [App\Http\Controllers\Restaurant\MenuController::class, 'index'])->name('menu.index');
    Route::get('/menu/create', [App\Http\Controllers\Restaurant\MenuController::class, 'create'])->name('menu.create');
    Route::post('/menu', [App\Http\Controllers\Restaurant\MenuController::class, 'store'])->name('menu.store');
    Route::get('/menu/{menu}/edit', [App\Http\Controllers\Restaurant\MenuController::class, 'edit'])->name('menu.edit');
    Route::put('/menu/{menu}', [App\Http\Controllers\Restaurant\MenuController::class, 'update'])->name('menu.update');
    Route::delete('/menu/{menu}', [App\Http\Controllers\Restaurant\MenuController::class, 'destroy'])->name('menu.destroy');
    Route::patch('/menu/{menu}/status', [App\Http\Controllers\Restaurant\MenuController::class, 'toggleStatus'])->name('menu.toggleStatus');
    // Toggle restaurant open/close
    Route::patch('/toggle-open', [RestaurantController::class, 'toggleOpenClose'])->name('toggleOpen');
});

/*
|--------------------------------------------------------------------------
| Admin Routes
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard',                         [AdminController::class, 'dashboard'])->name('dashboard');
    Route::get('/orders',                            [AdminController::class, 'orders'])->name('orders');
    Route::get('/drivers',                           [AdminController::class, 'drivers'])->name('drivers');
    Route::post('/drivers/{user}/approve',           [AdminController::class, 'approveDriver'])->name('drivers.approve');
    Route::post('/drivers/{user}/reject',            [AdminController::class, 'rejectDriver'])->name('drivers.reject');
    Route::post('/drivers/{driver}/warn',            [AdminController::class, 'warnDriver'])->name('drivers.warn');
    Route::post('/drivers/{driver}/unwarn',          [AdminController::class, 'unwarnDriver'])->name('drivers.unwarn');
    Route::post('/drivers/{driver}/suspend',         [AdminController::class, 'suspendDriver'])->name('drivers.suspend');
    Route::post('/drivers/{driver}/reinstate',       [AdminController::class, 'reinstateDriver'])->name('drivers.reinstate');
    Route::post('/suspicion/{suspicion}/review',     [AdminController::class, 'reviewSuspicion'])->name('suspicion.review');
    Route::get('/withdrawals',                       [AdminController::class, 'withdrawals'])->name('withdrawals');
    Route::post('/withdrawals/{withdrawal}/approve', [AdminController::class, 'approveWithdrawal'])->name('withdrawals.approve');
    Route::post('/withdrawals/{withdrawal}/reject',  [AdminController::class, 'rejectWithdrawal'])->name('withdrawals.reject');
});
?>
