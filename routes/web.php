<?php

use Illuminate\Support\Facades\Route;

Route::view('/dashboard', 'dashboard.index')->name('dashboard');
Route::view('/transactions', 'transactions.index')->name('transactions');
Route::view('/income', 'income.index')->name('income');
Route::view('/expenses', 'expenses.index')->name('expenses');
Route::view('/accounts', 'accounts.index')->name('accounts');
Route::view('/categories', 'categories.index')->name('categories');
Route::view('/budgets', 'budgets.index')->name('budgets');
Route::view('/reports', 'reports.index')->name('reports');
Route::view('/settings', 'settings.index')->name('settings');