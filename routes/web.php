<?php

use App\Http\Controllers\Customer\DashboardController as CustomerDashboard;
use App\Http\Controllers\Customer\VehicleController as CustomerVehicle;
use App\Http\Controllers\Customer\AppointmentController as CustomerAppointment;
use App\Http\Controllers\Customer\RepairController as CustomerRepair;
use App\Http\Controllers\Customer\InvoiceController as CustomerInvoice;
use App\Http\Controllers\Customer\ReminderController as CustomerReminder;
use App\Http\Controllers\Customer\EmergencyController as CustomerEmergency;
use App\Http\Controllers\Customer\ReviewController as CustomerReview;
use App\Http\Controllers\Customer\ProfileController as CustomerProfile;
use App\Http\Controllers\Mechanic\DashboardController as MechanicDashboard;
use App\Http\Controllers\Mechanic\CustomerController;
use App\Http\Controllers\Mechanic\VehicleController;
use App\Http\Controllers\Mechanic\AppointmentController;
use App\Http\Controllers\Mechanic\RepairController;
use App\Http\Controllers\Mechanic\InvoiceController;
use App\Http\Controllers\Mechanic\PartController;
use App\Http\Controllers\Mechanic\ServiceController;
use App\Http\Controllers\Mechanic\ReportController;
use App\Http\Controllers\Mechanic\SmsController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\SuperAdmin\DashboardController as SuperAdminDashboard;
use App\Http\Controllers\SuperAdmin\UserController;
use App\Http\Controllers\SuperAdmin\WorkshopController;
use App\Http\Controllers\SuperAdmin\PlanController;
use App\Http\Controllers\SuperAdmin\ReportController as SuperAdminReport;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    $user = auth()->user();

    if ($user->is_super_admin) {
        return redirect()->route('super-admin.dashboard');
    }

    if ($user->isOwner()) {
        return redirect()->route('mechanic.dashboard');
    }

    return redirect()->route('customer.dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

// ─── Super Admin Routes ───────────────────────────────────
Route::middleware(['auth', 'verified', 'super.admin'])->prefix('super-admin')->name('super-admin.')->group(function () {
    Route::get('/', [SuperAdminDashboard::class, 'index'])->name('dashboard');
    Route::resource('users', UserController::class);
    Route::resource('workshops', WorkshopController::class)->only(['index', 'show', 'update']);
    Route::post('workshops/{workshop}/toggle', [WorkshopController::class, 'toggle'])->name('workshops.toggle');
    Route::resource('plans', PlanController::class);
    Route::get('reports', [SuperAdminReport::class, 'index'])->name('reports');
});

// ─── Mechanic Owner Routes ────────────────────────────────
Route::middleware(['auth', 'verified', 'set.workshop'])->prefix('mechanic')->name('mechanic.')->group(function () {
    Route::get('/', [MechanicDashboard::class, 'index'])->name('dashboard');

    Route::resource('customers', CustomerController::class);
    Route::resource('vehicles', VehicleController::class);

    Route::resource('appointments', AppointmentController::class);
    Route::patch('appointments/{appointment}/confirm', [AppointmentController::class, 'confirm'])->name('appointments.confirm');
    Route::patch('appointments/{appointment}/cancel', [AppointmentController::class, 'cancel'])->name('appointments.cancel');

    Route::resource('repairs', RepairController::class);
    Route::patch('repairs/{repair}/status', [RepairController::class, 'updateStatus'])->name('repairs.status');
    Route::get('repairs/{repair}/pdf', [RepairController::class, 'pdf'])->name('repairs.pdf');

    Route::resource('invoices', InvoiceController::class);
    Route::get('invoices/{invoice}/print', [InvoiceController::class, 'print'])->name('invoices.print');

    Route::resource('parts', PartController::class);
    Route::resource('services', ServiceController::class);

    Route::get('reports', [ReportController::class, 'index'])->name('reports');

    Route::get('sms', [SmsController::class, 'index'])->name('sms.index');
    Route::post('sms/send', [SmsController::class, 'send'])->name('sms.send');
});

// ─── Customer Portal Routes ───────────────────────────────
Route::middleware(['auth', 'verified', 'set.workshop'])->prefix('customer')->name('customer.')->group(function () {
    Route::get('/', [CustomerDashboard::class, 'index'])->name('dashboard');

    Route::resource('vehicles', CustomerVehicle::class)->only(['index', 'show']);
    Route::get('vehicles/{vehicle}/health', [CustomerVehicle::class, 'health'])->name('vehicles.health');

    Route::resource('appointments', CustomerAppointment::class)->only(['index', 'store', 'destroy']);
    Route::patch('appointments/{appointment}/cancel', [CustomerAppointment::class, 'cancel'])->name('appointments.cancel');

    Route::resource('repairs', CustomerRepair::class)->only(['index', 'show']);
    Route::resource('invoices', CustomerInvoice::class)->only(['index', 'show']);
    Route::get('invoices/{invoice}/download', [CustomerInvoice::class, 'download'])->name('invoices.download');

    Route::get('reminders', [CustomerReminder::class, 'index'])->name('reminders');

    Route::get('emergency', [CustomerEmergency::class, 'create'])->name('emergency.create');
    Route::post('emergency', [CustomerEmergency::class, 'store'])->name('emergency.store');

    Route::post('reviews', [CustomerReview::class, 'store'])->name('reviews.store');

    Route::get('profile', [CustomerProfile::class, 'edit'])->name('profile.edit');
    Route::patch('profile', [CustomerProfile::class, 'update'])->name('profile.update');
});

// ─── Auth Routes ──────────────────────────────────────────
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
