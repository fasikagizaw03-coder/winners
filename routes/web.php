<?php

use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\Company\CompanyDashboardController;
use App\Http\Controllers\Company\CompanySettingsController;
use App\Http\Controllers\Company\EntryReportController;
use App\Http\Controllers\Company\KpiDefinitionController;
use App\Http\Controllers\Company\KpiSectionController;
use App\Http\Controllers\Company\TeamUserController;
use App\Http\Controllers\Kpi\AnalyticsController;
use App\Http\Controllers\Kpi\DashboardController;
use App\Http\Controllers\Kpi\WeekController;
use App\Http\Controllers\SuperAdmin\CompanyAdminController;
use App\Http\Controllers\SuperAdmin\CompanyController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return auth()->check()
        ? redirect()->route('home')
        : redirect()->route('login');
});

Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
Route::post('/login', [LoginController::class, 'login'])->name('login.attempt');
Route::post('/logout', [LoginController::class, 'logout'])->name('logout');

Route::middleware('auth')->group(function () {
    Route::get('profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::put('profile', [ProfileController::class, 'update'])->name('profile.update');

    Route::get('/home', function () {
        $u = request()->user();
        if (! $u) {
            return redirect()->route('login');
        }
        if ($u->isSuperAdmin()) {
            return redirect()->route('super.companies.index');
        }
        if ($u->isCompanyAdmin()) {
            return redirect()->route('company.dashboard');
        }

        return redirect()->route('kpi.dashboard');
    })->name('home');
});

Route::middleware(['auth', 'super_admin'])->prefix('super')->name('super.')->group(function () {
    Route::resource('companies', CompanyController::class);
    Route::get('companies/{company}/admins/create', [CompanyAdminController::class, 'create'])->name('companies.admins.create');
    Route::post('companies/{company}/admins', [CompanyAdminController::class, 'store'])->name('companies.admins.store');
});

Route::middleware(['auth', 'company_admin'])->prefix('company')->name('company.')->group(function () {
    Route::get('dashboard', CompanyDashboardController::class)->name('dashboard');
    Route::get('settings', CompanySettingsController::class)->name('settings');
    Route::resource('users', TeamUserController::class)->except(['show']);
    Route::resource('kpi-sections', KpiSectionController::class)->except(['show']);
    Route::resource('kpi-definitions', KpiDefinitionController::class)->except(['show']);
    Route::get('reports/users', [EntryReportController::class, 'byUser'])->name('reports.users');
    Route::get('reports/users/export', [EntryReportController::class, 'exportUserExcel'])->name('reports.users.export');
    Route::get('reports/kpis', [EntryReportController::class, 'byKpi'])->name('reports.kpis');
    Route::get('reports/kpis/export', [EntryReportController::class, 'exportKpiExcel'])->name('reports.kpis.export');
});

Route::middleware(['auth', 'kpi_member'])->prefix('kpi')->name('kpi.')->group(function () {
    Route::get('dashboard', DashboardController::class)->name('dashboard');
    Route::get('analytics', AnalyticsController::class)->name('analytics');
    Route::get('week', [WeekController::class, 'show'])->name('week');
    Route::get('week/export', [WeekController::class, 'exportExcel'])->name('week.export');
    Route::post('week', [WeekController::class, 'update'])->name('week.update');
});
