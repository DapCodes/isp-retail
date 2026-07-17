<?php

use App\Http\Controllers\CustomerController;
use App\Http\Controllers\CustomerPortalController;
use App\Http\Controllers\CustomerServiceController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\InvoiceController;
use App\Http\Controllers\MidtransController;
use App\Http\Controllers\NetworkController;
use App\Http\Controllers\PackageController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\RadiusController;
use App\Http\Controllers\TicketController;
use App\Http\Controllers\UserManagementController;
use Illuminate\Support\Facades\Route;

// Midtrans server-to-server callback (no auth, exempt from CSRF via bootstrap/app.php)
Route::post('/midtrans/callback', [MidtransController::class, 'callback'])->name('midtrans.callback');


Route::get('/', function () {
    return redirect()->route('login');
});

Route::middleware(['auth', 'verified'])->group(function () {

    Route::get('/dashboard', DashboardController::class)->name('dashboard');

    Route::middleware(['role:super_admin|owner|manager_operasional'])->group(function () {
        Route::get('customers/activation', [CustomerController::class, 'activationList'])->name('customers.activation');
        Route::get('customers/suspend', [CustomerController::class, 'suspendList'])->name('customers.suspend');
        Route::get('customers/terminate', [CustomerController::class, 'terminateList'])->name('customers.terminate');
        Route::post('customers/{customer}/activate', [CustomerController::class, 'activate'])->name('customers.activate');
        Route::post('customers/{customer}/suspend', [CustomerController::class, 'suspendAction'])->name('customers.suspend_action');
        Route::post('customers/{customer}/terminate', [CustomerController::class, 'terminateAction'])->name('customers.terminate_action');
        Route::resource('customers', CustomerController::class);
        Route::resource('services', CustomerServiceController::class);
    });

    Route::middleware(['role:super_admin|owner|manager_operasional'])->group(function () {
        Route::resource('packages', PackageController::class);
    });

    Route::middleware(['role:super_admin|owner|finance'])->group(function () {
        Route::get('invoices/reminder', [InvoiceController::class, 'reminder'])->name('invoices.reminder');
        Route::get('invoices/overdue', [InvoiceController::class, 'overdue'])->name('invoices.overdue');
        Route::post('invoices/{invoice}/pay', [MidtransController::class, 'createTransaction'])->name('invoices.pay');
        Route::resource('invoices', InvoiceController::class);
        Route::resource('payments', PaymentController::class)->only(['index', 'show', 'update']);
    });

    Route::middleware(['role:super_admin|owner|manager_operasional|noc'])->group(function () {
        Route::resource('tickets', TicketController::class)->except(['destroy']);
    });

    Route::middleware(['role:super_admin|owner|noc'])->group(function () {
        Route::get('/network', [NetworkController::class, 'index'])->name('network.index');
        Route::post('/network/sessions/{radacct}/disconnect', [NetworkController::class, 'disconnect'])->name('network.disconnect');

        // Radius & PPPoE routes
        Route::prefix('radius')->name('radius.')->group(function () {
            Route::get('accounts', [RadiusController::class, 'accounts'])->name('accounts');
            Route::get('sessions', [RadiusController::class, 'sessions'])->name('sessions');
            Route::post('sessions/{radacct}/disconnect', [RadiusController::class, 'disconnectSession'])->name('sessions.disconnect');
            Route::get('logs', [RadiusController::class, 'logs'])->name('logs');
            Route::get('history', [RadiusController::class, 'history'])->name('history');
            Route::get('profiles', [RadiusController::class, 'profiles'])->name('profiles');
        });
    });

    Route::middleware(['role:super_admin'])->group(function () {
        Route::resource('users', UserManagementController::class)->except(['show']);
    });

    Route::middleware(['role:customer'])->group(function () {
        Route::get('/portal', [CustomerPortalController::class, 'dashboard'])->name('portal.dashboard');
        Route::get('/portal/invoices', [CustomerPortalController::class, 'invoices'])->name('portal.invoices');
        Route::get('/portal/tickets', [CustomerPortalController::class, 'tickets'])->name('portal.tickets');
        Route::post('/portal/tickets', [CustomerPortalController::class, 'storeTicket'])->name('portal.tickets.store');
    });
});

require __DIR__.'/auth.php';
