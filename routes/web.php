<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProjectController;
use App\Http\Controllers\ProjectTypeController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/
Route::get('/', function () {
    return Redirect::to('login');
    //return view('welcome');
});
Auth::routes();
// Route::get('/', function () {
//     return view('home');
// });

Route::group(['middleware' => ['auth']], function() {
    Route::resource('roles', RoleController::class);
    Route::resource('users', UserController::class);
    Route::resource('products', ProductController::class);
    Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');
    Route::get('/logout', function(){
        Auth::logout();
        return Redirect::to('home');
    });
    Route::get('/projects', [ProjectController::class, 'index']);
    Route::post('projects', [ProjectController::class, 'store']);
    Route::get('fetch-projects', [ProjectController::class, 'fetchproject']);
    Route::get('edit-project/{id}', [ProjectController::class, 'edit']);
    Route::put('update-project/{id}', [ProjectController::class, 'update']);
    Route::delete('delete-project/{id}', [ProjectController::class, 'destroy']);

    Route::get('/project-types', [ProjectTypeController::class, 'index']);
    Route::post('project-types', [ProjectTypeController::class, 'store']);
    Route::get('fetch-project-types', [ProjectTypeController::class, 'fetchProjectType']);
    Route::get('edit-project-type/{id}', [ProjectTypeController::class, 'edit']);
    Route::put('update-project-type/{id}', [ProjectTypeController::class, 'update']);
    Route::delete('delete-project-type/{id}', [ProjectTypeController::class, 'destroy']);


    Route::resource('property-types', PropertyTypeController::class);
    Route::post('get_property_types', [App\Http\Controllers\PropertyTypeController::class, 'get_data']);

    Route::resource('properties', PropertyController::class);
    Route::post('get_properties', [App\Http\Controllers\PropertyController::class, 'get_data']);
    Route::resource('blocks', BlockController::class);
    Route::post('get_block', [App\Http\Controllers\BlockController::class, 'get_data']);
    Route::resource('plot-no', PlotNumberController::class);
    Route::post('get-plot-no', [App\Http\Controllers\PlotNumberController::class, 'get_data']);
    Route::resource('file-no', FileNumberController::class);
    Route::post('get-file-no', [App\Http\Controllers\FileNumberController::class, 'get_data']);
    Route::resource('plot-sizes', PlotSizeController::class);
    Route::post('get-plot-size', [App\Http\Controllers\PlotSizeController::class, 'get_data']);

    Route::resource('/customers', CustomerController::class);
    Route::post('get_customer', [App\Http\Controllers\CustomerController::class, 'get_data']);

    Route::resource('/agents', AgentsController::class);
    Route::post('get_agent', [App\Http\Controllers\AgentsController::class, 'get_data']);

    Route::resource('/payment-plans', PaymentPlanController::class);

    Route::resource('/on-installment', OnInstallmentController::class);
    Route::post('get-on-installment', 'OnInstallmentController@get_data');
    Route::get('installment_view/{id}','OnInstallmentController@installment_view');
    Route::post('installment_paid','OnInstallmentController@installment_paid');

    Route::post('getCustomer/{id}', [App\Http\Controllers\OnInstallmentController::class, 'getCustomer']);
    Route::post('getProperty/{id}', [App\Http\Controllers\OnInstallmentController::class, 'getProperty']);
    Route::post('getInstallmentPlan/{id}', [App\Http\Controllers\OnInstallmentController::class, 'getInstallmentPlan']);


    Route::resource('/on-cash', OnCashController::class);
    Route::post('/get-on-cash', [App\Http\Controllers\OnCashController::class, 'get_data']);
    Route::get('/merge', [App\Http\Controllers\MergeController::class, 'index']);
    Route::get('/transfer', [App\Http\Controllers\TransferController::class, 'index']);

    Route::get('/customer', [App\Http\Controllers\CustomerController::class, 'index']);

    Route::resource('/users', UserController::class);
    //Route::get('/users/view', [App\Http\Controllers\ViewUserController::class, 'index']);
    Route::get('/roles', [App\Http\Controllers\RoleController::class, 'index']);
    Route::get('/roles/view', [App\Http\Controllers\ViewRoleController::class, 'index']);
    Route::get('/permissions', [App\Http\Controllers\PermissionController::class, 'index']);
    Route::get('/staff-list', [App\Http\Controllers\StaffListController::class, 'index']);
    Route::resource('/root-account', RootAccountController::class);
    Route::post('get_root_account', [App\Http\Controllers\RootAccountController::class, 'get_data']);
    Route::resource('/head-account', HeadAccountController::class);
    Route::post('/get_head_account', [App\Http\Controllers\HeadAccountController::class, 'get_data']);
    Route::resource('/sub-head-account', SubHeadAccountController::class);
    Route::post('/get_sub_head_account', [App\Http\Controllers\SubHeadAccountController::class, 'get_data']);
    Route::resource('/transaction-account', TransactionAccountController::class);
    Route::post('/get_trans_acc', [App\Http\Controllers\TransactionAccountController::class, 'get_data']);
    Route::prefix('Reports')->group(function (){
        Route::get('/general-ledger', [App\Http\Controllers\GeneralLedgerController::class, 'index']);
        Route::post('general_ledger', 'GeneralLedgerController@general_ledger');
        Route::get('/trial-balance', [App\Http\Controllers\TrialBalanceController::class, 'index']);
        Route::post('trial_balance', 'TrialBalanceController@trial_balance');
        Route::get('/expense-summary', [App\Http\Controllers\ExpenseSummaryController::class, 'index']);
        Route::post('expense_summary', 'ExpenseSummaryController@expense_summary');
        Route::get('/chart-of-account', [App\Http\Controllers\ChartOfAccountController::class, 'index']);
        Route::get('/profit-loss', [App\Http\Controllers\ProfitLossController::class, 'index']);
        Route::post('profit_loss', 'ProfitLossController@profit_loss');
        Route::get('/balance-sheet', [App\Http\Controllers\BalanceSheetController::class, 'index']);
        Route::post('balance_sheet', 'BalanceSheetController@balance_sheet');
    });
    Route::resource('/receipt-vouchers', ReceiptVouchersController::class);
    Route::post('/get_receipt_vouchers', [App\Http\Controllers\ReceiptVouchersController::class, 'get_data']);
    Route::resource('/payment-vouchers', PaymentVouchersController::class);
    Route::post('get_payment_vouchers', [App\Http\Controllers\PaymentVouchersController::class, 'get_data']);
    Route::resource('/journal-vouchers', JournalVouchersController::class);
    Route::post('get_journal_vouchers', [App\Http\Controllers\JournalVouchersController::class, 'get_data']);
});

Route::view('property-details', 'customer.property-details')->name('property-details');
