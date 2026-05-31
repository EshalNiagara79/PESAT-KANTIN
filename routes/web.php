<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\CanteenSetController;
use App\Http\Controllers\MenuController;
use App\Http\Controllers\TransactionController;
use App\Http\Controllers\TransactionCustomerController;
use App\Http\Controllers\TopUpController;
use App\Http\Controllers\TopUpCancelController;
use App\Http\Controllers\TopUpSaldoController;
use App\Http\Controllers\MasterTopUpController;
use App\Http\Controllers\AppCostController;
use App\Http\Controllers\MasterAppCostController;
use App\Http\Controllers\CanteenCostController;
use App\Http\Controllers\MasterCanteenCostController;
use App\Http\Controllers\CanteenSaldoController;
use App\Http\Controllers\WithdrawController;
use App\Http\Controllers\WithdrawCanteenController;
use App\Http\Controllers\CanteenCostNonController;
use App\Http\Controllers\BuyerController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\OrderSelfController;
use App\Http\Controllers\CustomerOrderController;
use App\Http\Controllers\IncreasePriceController;
use App\Http\Controllers\PercentDistributionController;
use App\Http\Controllers\PercentDistributionTopUpController;
use App\Http\Controllers\ItSaldoController;
use App\Http\Controllers\CoopSaldoController;
use App\Http\Controllers\KopasusBuyerController;
use App\Http\Controllers\GenerateSaldoController;
use App\Http\Controllers\BlockCardController;
use App\Http\Controllers\ResetController;
use App\Http\Controllers\OmsetDailyController;

Route::get('/', [AuthController::class, 'showFormLogin'])->name('login');
Route::post('login', [AuthController::class, 'login']);

Route::prefix('order-self')->group(function () {
    Route::get('/', [OrderSelfController::class, 'index'])->name('order-self');
    Route::get('coba', [OrderSelfController::class, 'coba'])->name('coba-order-self');
    Route::get('building-1', [OrderSelfController::class, 'building_1']);
    Route::get('building-3', [OrderSelfController::class, 'building_3']);
    Route::get('penus', [OrderSelfController::class, 'penus']);
    Route::get('kbs', [OrderSelfController::class, 'kbs']);
    Route::get('menu', [OrderSelfController::class, 'menu'])->name('order-self.menu');
    Route::post('pay', [OrderSelfController::class, 'pay'])->name('order-self.pay');
    Route::post('pay-coba', [OrderSelfController::class, 'pay_coba'])->name('order-self.pay-coba');
    Route::post('pay-voucher', [OrderSelfController::class, 'pay_voucher'])->name('order-self.pay-voucher');
    Route::post('refresh-csrf', [OrderSelfController::class, 'refresh_csrf'])->name('order-self.refresh-csrf');
});

Route::middleware(['auth'])->group(function () {
    Route::get('home', [HomeController::class, 'index'])->name('home');
    Route::post('customer-update-pass', [HomeController::class, 'customer_update_pass'])->name('home.customer-update-pass');
    Route::post('customer-update-hp', [HomeController::class, 'customer_update_hp'])->name('home.customer-update-hp');
    Route::post('logout', [AuthController::class, 'logout'])->name('logout');

    Route::prefix('order')->group(function () {
        Route::get('/', [OrderController::class, 'index'])->name('order');
        Route::post('/', [OrderController::class, 'store']);
        Route::get('menu', [OrderController::class, 'menu']);
        Route::get('preview', [OrderController::class, 'live'])->name('order.preview');
    });

    Route::prefix('canteen-set')->group(function () {
        Route::get('/', [CanteenSetController::class, 'index'])->name('canteen-set');
        Route::post('/', [CanteenSetController::class, 'update']);
    });

    Route::prefix('menu')->group(function () {
        Route::get('/', [MenuController::class, 'index'])->name('menu');
        Route::get('data', [MenuController::class, 'data'])->name('menu.data');
        Route::get('download', [MenuController::class, 'download'])->name('menu.download');
        Route::post('/', [MenuController::class, 'store']);
        Route::post('update', [MenuController::class, 'update'])->name('menu.update');
        Route::delete('/{id}', [MenuController::class, 'destroy'])->name('menu.delete');
    });

    Route::prefix('transaction')->group(function () {
        Route::get('/', [TransactionController::class, 'index'])->name('transaction');
        Route::get('data', [TransactionController::class, 'data'])->name('transaction.data');
        Route::get('/{id}/show', [TransactionController::class, 'show'])->name('transaction.show');
        Route::get('download', [TransactionController::class, 'download'])->name('transaction.download');
        Route::get('download/{id}/show', [TransactionController::class, 'download_show'])->name('transaction.show.download');
    });

    Route::prefix('transaction-customer')->group(function () {
        Route::get('/', [TransactionCustomerController::class, 'index'])->name('transaction-customer');
        Route::get('data', [TransactionCustomerController::class, 'data'])->name('transaction-customer.data');
        Route::get('/{id}/show', [TransactionCustomerController::class, 'show'])->name('transaction-customer.show');
        Route::get('download', [TransactionCustomerController::class, 'download'])->name('transaction-customer.download');
        Route::get('download/{id}/show', [TransactionCustomerController::class, 'download_show'])->name('transaction-customer.show.download');
    });

    Route::prefix('topup')->group(function () {
        Route::get('/', [TopUpController::class, 'index'])->name('topup');
        Route::get('data', [TopUpController::class, 'data'])->name('topup.data');
        Route::get('download', [TopUpController::class, 'download'])->name('topup.download');
        Route::post('name-search', [TopUpController::class, 'name_search'])->name('topup.name-search');
        Route::post('pos-search', [TopUpController::class, 'pos_search'])->name('topup.pos-search');
        Route::post('/', [TopUpController::class, 'store']);
        Route::post('cancel', [TopUpController::class, 'cancel'])->name('topup.cancel');
        // Route::get('gen-data', [TopUpController::class, 'gen_data']);
    });

    Route::prefix('topup-cancel')->group(function () {
        Route::get('/', [TopUpCancelController::class, 'index'])->name('topup-cancel');
        Route::get('data', [TopUpCancelController::class, 'data'])->name('topup-cancel.data');
        Route::get('download', [TopUpCancelController::class, 'download'])->name('topup-cancel.download');
    });

    Route::prefix('master-topup')->group(function () {
        Route::get('/', [MasterTopUpController::class, 'index'])->name('master-topup');
        Route::get('data', [MasterTopUpController::class, 'data'])->name('master-topup.data');
        Route::post('/', [MasterTopUpController::class, 'store']);
        Route::post('update', [MasterTopUpController::class, 'update'])->name('master-topup.update');
        Route::delete('/{id}/delete', [MasterTopUpController::class, 'destroy'])->name('master-topup.delete');
    });

    Route::prefix('app-cost')->group(function () {
        Route::get('/', [AppCostController::class, 'index'])->name('app-cost');
        Route::get('data', [AppCostController::class, 'data'])->name('app-cost.data');
        Route::post('/', [AppCostController::class, 'store']);
        Route::get('download', [AppCostController::class, 'download'])->name('app-cost.download');
    });

    Route::prefix('master-app-cost')->group(function () {
        Route::get('/', [MasterAppCostController::class, 'index'])->name('master-app-cost');
        Route::post('/', [MasterAppCostController::class, 'update']);
    });

    Route::prefix('canteen-cost')->group(function () {
        Route::get('/', [CanteenCostController::class, 'index'])->name('canteen-cost');
        Route::get('data', [CanteenCostController::class, 'data'])->name('canteen-cost.data');
        Route::post('name-search', [CanteenCostController::class, 'name_search'])->name('canteen-cost.name-search');
        Route::post('/', [CanteenCostController::class, 'store']);
        Route::get('download', [CanteenCostController::class, 'download'])->name('canteen-cost.download');
    });

    Route::prefix('master-canteen-cost')->group(function () {
        Route::get('/', [MasterCanteenCostController::class, 'index'])->name('master-canteen-cost');
        Route::post('/', [MasterCanteenCostController::class, 'update']);
    });

    Route::prefix('canteen-saldo')->group(function () {
        Route::get('/', [CanteenSaldoController::class, 'index'])->name('canteen-saldo');
        Route::get('data', [CanteenSaldoController::class, 'data'])->name('canteen-saldo.data');
        Route::post('/', [CanteenSaldoController::class, 'store']);
        Route::get('download', [CanteenSaldoController::class, 'download'])->name('canteen-saldo.download');
        Route::get('/{id}/show', [CanteenSaldoController::class, 'show'])->name('canteen-saldo.show');
        Route::get('show-data', [CanteenSaldoController::class, 'show_data'])->name('canteen-saldo.show.data');
        Route::get('show/{id}/download', [CanteenSaldoController::class, 'show_download'])->name('canteen-saldo.show.download');
        Route::delete('/{id}', [CanteenSaldoController::class, 'destroy'])->name('canteen-saldo.delete');
        Route::get('/{id}/transaction', [CanteenSaldoController::class, 'transaction'])->name('canteen-saldo.transaction');
        Route::get('transaction-data', [CanteenSaldoController::class, 'transaction_data'])->name('canteen-saldo.transaction.data');
        Route::get('/{id_user_canteen}/transaction/{id_trans}/show', [CanteenSaldoController::class, 'transaction_show'])->name('canteen-saldo.transaction.show');
        Route::get('transaction-show/{id}/download', [CanteenSaldoController::class, 'transaction_show_download'])->name('canteen-saldo.transaction.show.download');
        Route::get('transaction-download', [CanteenSaldoController::class, 'transaction_download'])->name('canteen-saldo.transaction.download');
    });

    Route::prefix('withdraw')->group(function () {
        Route::get('/', [WithdrawController::class, 'index'])->name('withdraw');
        Route::get('data', [WithdrawController::class, 'data'])->name('withdraw.data');
        Route::post('name-search', [WithdrawController::class, 'name_search'])->name('withdraw.name-search');
        Route::post('/', [WithdrawController::class, 'store']);
        Route::get('download', [WithdrawController::class, 'download'])->name('withdraw.download');
    });

    Route::prefix('withdraw-canteen')->group(function () {
        Route::get('/', [WithdrawCanteenController::class, 'index'])->name('withdraw-canteen');
        Route::get('data', [WithdrawCanteenController::class, 'data'])->name('withdraw-canteen.data');
        Route::get('download', [WithdrawCanteenController::class, 'download'])->name('withdraw-canteen.download');
    });

    Route::prefix('canteen-cost-non')->group(function () {
        Route::get('/', [CanteenCostNonController::class, 'index'])->name('canteen-cost-non');
        Route::get('data', [CanteenCostNonController::class, 'data'])->name('canteen-cost-non.data');
        Route::post('/', [CanteenCostNonController::class, 'store']);
        Route::delete('/{id}', [CanteenCostNonController::class, 'destroy'])->name('canteen-cost-non.delete');
    });

    Route::prefix('user')->group(function () {
        Route::get('/', [BuyerController::class, 'index'])->name('buyer');
        Route::get('data', [BuyerController::class, 'data'])->name('buyer.data');
        Route::post('/', [BuyerController::class, 'store']);
        Route::get('download-template', [BuyerController::class, 'download_template'])->name('buyer.download-template');
        Route::post('upload', [BuyerController::class, 'upload'])->name('buyer.upload');
        Route::post('update', [BuyerController::class, 'update'])->name('buyer.update');
        Route::post('reset-pass/{id}', [BuyerController::class, 'reset_pass'])->name('buyer.reset-pass');
        Route::delete('/{id}', [BuyerController::class, 'destroy'])->name('buyer.delete');
    });

    Route::prefix('admin')->group(function () {
        Route::get('/', [AdminController::class, 'index'])->name('admin');
        Route::get('data', [AdminController::class, 'data'])->name('admin.data');
        Route::post('/', [AdminController::class, 'store']);
        Route::post('update', [AdminController::class, 'update'])->name('admin.update');
        Route::post('reset-pass/{id}', [AdminController::class, 'reset_pass'])->name('admin.reset-pass');
        Route::delete('/{id}', [AdminController::class, 'destroy'])->name('admin.delete');
    });

    Route::prefix('customer-order')->group(function () {
        Route::get('/', [CustomerOrderController::class, 'index'])->name('customer-order');
        Route::get('data', [CustomerOrderController::class, 'data'])->name('customer-order.data');
        Route::get('/{old}/data-check-plus', [CustomerOrderController::class, 'data_check_plus'])->name('customer-order.data-check-plus');
        Route::post('/', [CustomerOrderController::class, 'finish']);
        Route::post('cancel-order', [CustomerOrderController::class, 'cancel_order'])->name('customer-order.cancel-order');
        Route::get('download', [CustomerOrderController::class, 'download'])->name('customer-order.download');
    });

    Route::prefix('increase-price')->group(function () {
        Route::get('/', [IncreasePriceController::class, 'index'])->name('increase-price');
        Route::post('/', [IncreasePriceController::class, 'update']);
    });

    Route::prefix('percent-distribution')->group(function () {
        Route::get('/', [PercentDistributionController::class, 'index'])->name('percent-distribution');
        Route::post('/', [PercentDistributionController::class, 'update']);
    });

    Route::prefix('percent-distribution-topup')->group(function () {
        Route::get('/', [PercentDistributionTopUpController::class, 'index'])->name('percent-distribution-topup');
        Route::post('/', [PercentDistributionTopUpController::class, 'update']);
    });

    Route::prefix('topup-saldo')->group(function () {
        Route::get('/', [TopUpSaldoController::class, 'index'])->name('topup-saldo');
        Route::get('data', [TopUpSaldoController::class, 'data'])->name('topup-saldo.data');
        Route::get('download', [TopUpSaldoController::class, 'download'])->name('topup-saldo.download');
    });

    Route::prefix('it-saldo')->group(function () {
        Route::get('/', [ItSaldoController::class, 'index'])->name('it-saldo');
        Route::get('data', [ItSaldoController::class, 'data'])->name('it-saldo.data');
        Route::get('download', [ItSaldoController::class, 'download'])->name('it-saldo.download');
    });

    Route::prefix('coop-saldo')->group(function () {
        Route::get('/', [CoopSaldoController::class, 'index'])->name('coop-saldo');
        Route::get('data', [CoopSaldoController::class, 'data'])->name('coop-saldo.data');
        Route::get('download', [CoopSaldoController::class, 'download'])->name('coop-saldo.download');
    });

    Route::prefix('kopasus-buyer')->group(function () {
        Route::get('/', [KopasusBuyerController::class, 'index'])->name('kopasus-buyer');
        Route::get('data', [KopasusBuyerController::class, 'data'])->name('kopasus-buyer.data');
        Route::post('update', [KopasusBuyerController::class, 'update'])->name('kopasus-buyer.update');
    });

    Route::prefix('generate-saldo')->group(function () {
        Route::get('/', [GenerateSaldoController::class, 'index'])->name('generate-saldo');
        Route::get('data', [GenerateSaldoController::class, 'data'])->name('generate-saldo.data');
        Route::post('/', [GenerateSaldoController::class, 'store']);
        Route::get('update-class', [GenerateSaldoController::class, 'update_class']);
        Route::get('update-histori', [GenerateSaldoController::class, 'update_histori']);
        Route::get('update-histori-kd', [GenerateSaldoController::class, 'update_histori_kd']);
    });

    Route::prefix('block-card')->group(function () {
        Route::get('/', [BlockCardController::class, 'index'])->name('block-card');
        Route::get('data', [BlockCardController::class, 'data'])->name('block-card.data');
        Route::post('block', [BlockCardController::class, 'block'])->name('block-card.block');
        Route::post('unblock', [BlockCardController::class, 'unblock'])->name('block-card.unblock');
    });

    Route::prefix('reset')->group(function () {
        Route::get('/', [ResetController::class, 'index'])->name('reset');
        Route::get('data', [ResetController::class, 'data'])->name('reset.data');
        Route::post('reset', [ResetController::class, 'reset'])->name('reset.reset');
    });

    Route::prefix('omset-daily')->group(function () {
        Route::get('/', [OmsetDailyController::class, 'index'])->name('omset-daily');
        Route::get('data', [OmsetDailyController::class, 'data'])->name('omset-daily.data');
        Route::get('generate', [OmsetDailyController::class, 'generate'])->name('omset-daily.generate');
        Route::get('download', [OmsetDailyController::class, 'download'])->name('omset-daily.download');
    });
});
