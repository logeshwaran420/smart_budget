<?php

use App\Http\Controllers\AccountController;
use App\Http\Controllers\BudgetController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\TransactionController;
use Illuminate\Support\Facades\Route;


Route::middleware(['auth'])->group(function () {


    Route::get('/', [DashboardController::class,'index'])->name('dashboard.index');

    Route::controller(AccountController::class)->group(function(){

        Route::get('/accounts', 'index')->name('accounts.index');
        Route::post('/accounts/store', 'store')->name('accounts.store');
        Route::post('/accounts/update', 'update')->name('accounts.update');
        Route::get('/accounts/destroy/{id}', 'destroy')->name('accounts.destroy');

    });
   
    Route::controller(CategoryController::class)->group(function(){

        Route::get('/categories','index')->name('categories.index');
        Route::post('/categories/store','store')->name('categories.store');
        Route::post('/categories/update','update')->name('categories.update');
        Route::delete('/categories/destroy/{category}','destroy')->name('categories.destroy');

    });


    Route::controller(TransactionController::class)->group(function(){

        Route::get('/transactions','index')->name('transactions.index');
        Route::post('/transactions/store','store')->name('transactions.store');

    });
    Route::controller(BudgetController::class)->group(function(){

        Route::get('/budgets','index')->name('budgets.index');
        Route::post('/budgets/store','store')->name('budgets.store');
        Route::post('/budgets/update','update')->name('budgets.update');
        Route::delete('/budgets/destroy/{id}','destroy')->name('budgets.destroy');

    });


});






require __DIR__.'/auth.php';
