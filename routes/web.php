<?php

use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\CustomerController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\FollowUpController;
use App\Http\Controllers\LeadController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ReportController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

Route::get('/dashboard', [DashboardController::class, 'dashboard'])
    ->middleware(['auth'])
    ->name('dashboard');

    Route::resource('leads', LeadController::class)
    ->middleware('auth');

    Route::get('/followups', [FollowUpController::class, 'index'])
    ->name('followups.index');
    Route::delete('/followups/{id}', [FollowUpController::class, 'destroy'])
    ->name('followups.delete');
    Route::post('/followups', [FollowUpController::class, 'store'])
    ->name('followups.store');

Route::put('/followups/update/{id}', [FollowUpController::class, 'update'])
    ->name('followups.update');


Route::get('/customers', [CustomerController::class, 'index'])
    ->middleware('auth')
    ->name('customers.index');

    Route::get('/leads/convert/{id}', [LeadController::class, 'convertToCustomer'])
    ->name('leads.convert');

    Route::get('/leads/{id}/convert', [LeadController::class, 'convertToCustomer'])
    ->name('leads.convert');

    Route::post('/leads/{id}/convert', [LeadController::class, 'convertToCustomer'])
    ->name('leads.convert');


    Route::post('/followups/{id}/contact', [FollowUpController::class, 'markContact'])
    ->name('followups.contact');
    
    Route::post('/leads/assign/{id}', [LeadController::class, 'assign'])
    ->name('leads.assign');

    Route::get('/my-leads', [LeadController::class, 'myLeads'])
    ->name('leads.my');
    
 Route::middleware(['auth', \App\Http\Middleware\AdminMiddleware::class])->group(function () {

    Route::get('/admin/dashboard', function () {
        return view('admin.dashboard');
    })->name('admin.dashboard');

});


Route::middleware(['auth', \App\Http\Middleware\AdminMiddleware::class])->group(function () {

    Route::get('/admin/dashboard', function () {
        return view('admin.dashboard');
    })->name('admin.dashboard');

    Route::get('/users', [UserController::class, 'index'])->name('users.index');
    Route::post('/users/store', [UserController::class, 'store'])->name('users.store');
    Route::get('/users/edit/{id}', [UserController::class, 'edit'])->name('users.edit');
    Route::post('/users/update/{id}', [UserController::class, 'update'])->name('users.update');
    Route::delete('/users/delete/{id}', [UserController::class, 'destroy'])->name('users.delete');
});

Route::middleware(['auth', \App\Http\Middleware\AdminMiddleware::class])
    ->group(function () {

        Route::resource('users', UserController::class);

    });
    
    Route::put(
    '/my-leads/update-status/{id}',
    [LeadController::class, 'updateStatus']
)->name('leads.status');

Route::put('/my-leads/status/{id}',
    [LeadController::class, 'updateStatus'])
    ->name('my-leads.status');
    

    Route::post('/followups/store', [FollowUpController::class, 'store']);
    Route::get('/my-leads', [LeadController::class, 'myLeads'])->name('leads.my');

    Route::get('/profile', function () {
    return view('profile');
})->name('profile');


// Route::prefix('leads')->group(function () {

//     Route::get('/new-count', [LeadController::class, 'getNewLeadCount'])
//         ->name('leads.newCount');

//     Route::get('/{lead}', [LeadController::class, 'show'])
//         ->whereNumber('lead')
//         ->name('leads.show');

// });

Route::get('/pending-lead-count', [LeadController::class, 'getPendingLeadCount'])
    ->name('leads.pending.count');

    // Route::post('/followups/store-from-lead', [FollowUpController::class, 'storeFromLead'])
    // ->name('followups.store.from.lead');

    Route::post('/followups', [FollowUpController::class, 'store'])
    ->name('followups.store');

    Route::get('/reports/users', [ReportController::class, 'userReport'])
    ->name('reports.users');


require __DIR__.'/auth.php';
