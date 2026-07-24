<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\PurchaseController;
use App\Http\Controllers\SaleController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\WhatsAppController;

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

// Authentication routes
Route::get('/', function () {
    return redirect()->route('login');
});

Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.post');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// WhatsApp routes (public for webhooks)
Route::prefix('whatsapp')->group(function () {
    Route::get('/webhook', [WhatsAppController::class, 'verifyWebhook'])->name('whatsapp.webhook.verify');
    Route::post('/webhook', [WhatsAppController::class, 'handleWebhook'])->name('whatsapp.webhook');
    Route::get('/status', [WhatsAppController::class, 'status'])->name('whatsapp.status');
    Route::get('/test', function () {
        return view('whatsapp.test');
    })->name('whatsapp.test.page');
});

// Protected routes (require authentication)
Route::middleware(['auth'])->group(function () {
    // Dashboard
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Purchase routes
    Route::resource('purchases', PurchaseController::class);

    // Sale routes
    Route::resource('sales', SaleController::class);
    Route::get('/sales/{sale}/bill', [SaleController::class, 'generateBill'])->name('sales.bill');
    Route::post('/sales/{sale}/whatsapp', [SaleController::class, 'sendBillViaWhatsApp'])->name('sales.whatsapp');
    Route::get('/purchase-info/{purchase}', [SaleController::class, 'getPurchaseInfo'])->name('sales.purchase-info');

    // Report routes
    Route::get('/reports/purchase', [ReportController::class, 'purchaseReport'])->name('reports.purchase');
    Route::get('/reports/sales', [ReportController::class, 'salesReport'])->name('reports.sales');

    // WhatsApp testing routes (protected)
    Route::prefix('whatsapp')->group(function () {
        Route::post('/test', [WhatsAppController::class, 'test'])->name('whatsapp.test');
        Route::post('/test-phone', [WhatsAppController::class, 'testPhoneFormat'])->name('whatsapp.test.phone');
    });
});

// Route for creating super admin (remove in production)
Route::get('/create-super-admin', [AuthController::class, 'createSuperAdmin'])->name('create.super.admin');
