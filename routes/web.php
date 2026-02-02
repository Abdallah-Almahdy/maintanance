<?php

use App\Http\Controllers\admin\customersController;
use App\Http\Controllers\admin\dashboardController;
use App\Http\Controllers\admin\itemsController;
use App\Http\Controllers\admin\itemsNamesController;
use App\Http\Controllers\admin\itemsOwnersController;
use App\Http\Controllers\admin\itemsTypesController;
use App\Http\Controllers\admin\maintenanceCenterController;
use App\Http\Controllers\admin\transactionsController;
use App\Http\Controllers\admin\transactionsNamesController;
use App\Http\Controllers\admin\warehouseController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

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

Route::group(['middleware' => 'auth',], function () {
    //    dashboard
    Route::get('/dashboard', [dashboardController::class, 'index'])->name('dashboard');

    //    customers العملاء
    Route::resource('customers', customersController::class);
    Route::post('customers/customer_search', [customersController::class, 'customer_search'])->name('customers_search');
    Route::post('customers/customer_reload', [customersController::class, 'customer_reload'])->name('customers_reload');

    //    maintenance_center مراكز الصيانة
    Route::resource('maintenance_center', maintenanceCenterController::class);

    //    transactions_names اسماء الحركات
    Route::resource('transactions_names', transactionsNamesController::class);

    //    items_types  فئات
    Route::resource('items_types', itemsTypesController::class);

    //    items_names ماركات
    Route::resource('items_names', itemsNamesController::class);

    //    items_owners مالك الصنف
    Route::resource('items_owners', itemsOwnersController::class);


    //    warehouse  (admin only)المخزن
    Route::group(['middleware' => 'check_admin'], function () {
        Route::resource('warehouse', warehouseController::class);
        Route::post('warehouse/warehouse_filter', [warehouseController::class, 'warehouse_filter'])->name('warehouse_filter');
        Route::post('warehouse/warehouse_reload', [warehouseController::class, 'warehouse_reload'])->name('warehouse_reload');
        Route::get('warehouse/printItemaBarcode/{id}', [itemsController::class, 'printItemaBarcode'])->name('printItemaBarcode');
        Route::get('warehouse/printItemCard/{id}', [itemsController::class, 'printItemCard'])->name('printItemCard');
    });


    //    items الاصناف
    Route::resource('items', itemsController::class);
    Route::post('items/item_search', [itemsController::class, 'item_search'])->name('item_search');
    Route::post('items/index_reload', [itemsController::class, 'index_reload'])->name('index_reload');
    Route::get('items/printItemaBarcode/{id}', [itemsController::class, 'printItemaBarcode'])->name('printItemaBarcode');


    //    transactions الحركات
    Route::resource('transactions', transactionsController::class);
    Route::post('transactions/item_info', [transactionsController::class, 'item_info'])->name('itemInfo');
    Route::post('transactions/last_transaction', [transactionsController::class, 'last_transaction'])->name('last_transaction');
    Route::post('transactions/item_search', [transactionsController::class, 'transaction_search'])->name('transaction_search');
    Route::post('transactions/transaction_reload', [transactionsController::class, 'transaction_reload'])->name('transaction_reload');
    Route::post('transactions/get_transaction_info', [transactionsController::class, 'get_transaction_info'])->name('get_transaction_info');
    Route::get('transactions/info/{id}', [transactionsController::class, 'info'])->name('transactions.info');
    Route::get('transactions/printTransactionsWina4/{id}', [transactionsController::class, 'printTransactionsWina4'])->name('printTransactionsWina4');
    Route::post('transactions/getItemsFromCustomerId', [transactionsController::class, 'getItemsFromCustomerId'])->name('getItemsFromCustomerId');

    Route::get('testbarcode', [transactionsController::class, 'testbarcode'])->name('testbarcode');
});

Route::get('/', function () {
    return view('auth.login');
})->middleware('guest');


Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__ . '/auth.php';


Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');
