<?php

use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\ReportController as AdminReportController;
use App\Http\Controllers\Admin\SupplierController as AdminSupplierController;
use App\Http\Controllers\Admin\UserController as AdminUserController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\Staff\DashboardController as StaffDashboardController;
use App\Http\Controllers\Staff\InventoryController as StaffInventoryController;
use App\Http\Controllers\Staff\ProductController as StaffProductController;
use App\Http\Controllers\Staff\SaleController as StaffSaleController;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    $user = Auth::user();

    if ($user?->role === User::ROLE_ADMIN) {
        return redirect()->route('admin.dashboard');
    }

    return redirect()->route('staff.dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

Route::prefix('admin')->name('admin.')->middleware(['auth', 'verified', 'role:admin'])->group(function () {
    Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('dashboard');
    Route::resource('users', AdminUserController::class);
    Route::resource('suppliers', AdminSupplierController::class);

    Route::get('/reports', [AdminReportController::class, 'index'])->name('reports.index');
    Route::get('/reports/export', [AdminReportController::class, 'export'])->name('reports.export');
    Route::get('/reports/print', [AdminReportController::class, 'print'])->name('reports.print');
});

Route::prefix('staff')->name('staff.')->middleware(['auth', 'verified', 'role:staff'])->group(function () {
    Route::get('/dashboard', [StaffDashboardController::class, 'index'])->name('dashboard');
    Route::resource('products', StaffProductController::class)->except(['show']);

    Route::get('/inventory', [StaffInventoryController::class, 'index'])->name('inventory.index');
    Route::post('/inventory', [StaffInventoryController::class, 'store'])->name('inventory.store');

    Route::get('/sales', [StaffSaleController::class, 'index'])->name('sales.index');
    Route::get('/sales/create', [StaffSaleController::class, 'create'])->name('sales.create');
    Route::post('/sales', [StaffSaleController::class, 'store'])->name('sales.store');
    Route::get('/sales/{sale}', [StaffSaleController::class, 'show'])->name('sales.show');
    Route::get('/sales/{sale}/receipt', [StaffSaleController::class, 'receipt'])->name('sales.receipt');
});

require __DIR__.'/auth.php';
