<?php

use App\Http\Controllers\AccountStatementController;
use App\Http\Controllers\TransactionHistoryController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\IdentityVerificationController;
use App\Http\Controllers\BeneficiaryController;
use App\Http\Controllers\BillPaymentController;
use App\Http\Controllers\RechargeController;
use App\Http\Controllers\SavingsGoalController;
use App\Http\Controllers\RecurringBillController;
use App\Http\Controllers\ExpenseSplitController;
use App\Http\Controllers\WalletController;
use App\Http\Controllers\TransferController;
use App\Http\Controllers\CashOutController;
use App\Http\Controllers\LimitController;
use App\Http\Controllers\FreezeController;
use App\Http\Controllers\AdminFreezeController;
use App\Http\Controllers\AdminVerificationController;
use App\Http\Controllers\ScheduledTransferController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DisputeController;
use App\Http\Controllers\AdminDisputeController;
use App\Http\Controllers\AdminFeeRuleController;

Route::get('/', fn () => redirect()->route('login'));

Route::middleware('guest')->group(function () {
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:5,1');
});

Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    Route::middleware('role:customer')->group(function () {
        Route::get('/dashboard', fn () => view('dashboard'))->name('dashboard');
        Route::get('/verification', [IdentityVerificationController::class, 'show'])->name('verification.show');
        Route::post('/verification', [IdentityVerificationController::class, 'store'])->name('verification.store');
        Route::resource('beneficiaries', BeneficiaryController::class)->except(['show']);
        Route::get('/freeze', [FreezeController::class, 'show'])->name('freeze.show');
        Route::post('/freeze', [FreezeController::class, 'freeze'])->name('freeze.store');
        Route::post('/freeze/reactivation', [FreezeController::class, 'requestReactivation'])->name('freeze.reactivate');

        Route::get('/profile', [ProfileController::class, 'show'])->name('profile.show');
        Route::put('/profile', [ProfileController::class, 'update'])->name('profile.update');

        Route::get('/profile/pin', [ProfileController::class, 'pinForm'])->name('pin.form');
        Route::put('/profile/pin', [ProfileController::class, 'updatePin'])
            ->middleware('throttle:5,1')->name('pin.update');

        // F11: Utility bill payment
        Route::get('/payments', [BillPaymentController::class, 'form'])->name('payments.form');
        Route::post('/payments/preview', [BillPaymentController::class, 'preview'])->name('payments.preview');
        Route::post('/payments/pay', [BillPaymentController::class, 'pay'])
            ->middleware(['throttle:5,1', 'not.frozen'])->name('payments.pay');

        // F12: Mobile recharge
        Route::get('/recharge', [RechargeController::class, 'form'])->name('recharge.form');
        Route::post('/recharge/pay', [RechargeController::class, 'pay'])
            ->middleware(['throttle:5,1', 'not.frozen'])->name('recharge.pay');

        // F15: Savings goals
        Route::get('/savings', [SavingsGoalController::class, 'index'])->name('savings.index');
        Route::post('/savings', [SavingsGoalController::class, 'store'])->name('savings.store');
        Route::post('/savings/{id}/add', [SavingsGoalController::class, 'addMoney'])
            ->middleware('throttle:5,1')->name('savings.add');
        Route::delete('/savings/{id}', [SavingsGoalController::class, 'destroy'])
            ->middleware('throttle:5,1')->name('savings.destroy');

        // F14: Recurring bills
        Route::get('/recurring', [RecurringBillController::class, 'index'])->name('recurring.index');
        Route::post('/recurring', [RecurringBillController::class, 'store'])
            ->middleware('throttle:5,1')->name('recurring.store');
        Route::get('/recurring/{id}/edit', [RecurringBillController::class, 'edit'])->name('recurring.edit');
        Route::put('/recurring/{id}', [RecurringBillController::class, 'update'])->name('recurring.update');
        Route::delete('/recurring/{id}', [RecurringBillController::class, 'cancel'])->name('recurring.cancel');

        // F13: Group expense splitting
        Route::get('/split', [ExpenseSplitController::class, 'index'])->name('split.index');
        Route::get('/split/create', [ExpenseSplitController::class, 'create'])->name('split.create');
        Route::post('/split', [ExpenseSplitController::class, 'store'])->name('split.store');
        Route::post('/split/{id}/pay', [ExpenseSplitController::class, 'pay'])
            ->middleware(['throttle:5,1', 'not.frozen'])->name('split.pay');


        // F16: Transaction History
        Route::get('/transactions', [TransactionHistoryController::class, 'index'])
            ->name('transactions.index');
        
        // F17: Account Statement
        Route::get('/account-statement', [AccountStatementController::class, 'index'])
            ->name('statements.index');

        Route::get('/account-statement/download', [AccountStatementController::class, 'download'])
            ->name('statements.download');
        
        // F18: Customer Transaction Dispute Submission
        Route::get('/disputes', [DisputeController::class, 'index'])
            ->name('disputes.index');

        Route::post('/disputes', [DisputeController::class, 'store'])
            ->middleware('throttle:5,1')
            ->name('disputes.store');
        


        // F06: Simulated Wallet Top-up
        Route::get('/wallet', [WalletController::class, 'index'])
            ->name('wallet.index');

        Route::get('/wallet/topup', [WalletController::class, 'topup'])
            ->name('wallet.topup');

        Route::post('/wallet/topup', [WalletController::class, 'processTopup'])
            ->middleware('throttle:5,1')
            ->name('wallet.process');

        Route::get('/wallet/receipt/{transaction}', [WalletController::class, 'receipt'])
            ->name('wallet.receipt');

        // F07: Transfer money between customers
        Route::get('/transfer', [TransferController::class, 'create'])
            ->name('transfer.create');

        Route::post('/transfer', [TransferController::class, 'store'])
            ->middleware(['throttle:5,1', 'not.frozen'])
            ->name('transfer.store');

        Route::get('/transfer/receipt/{transferReference}', [TransferController::class, 'receipt'])
            ->name('transfer.receipt');

        
        // F08: Cash out to agent
        Route::get('/cash-out', [CashOutController::class, 'create'])
            ->name('cashout.create');

        Route::post('/cash-out', [CashOutController::class, 'store'])
            ->middleware(['throttle:5,1', 'not.frozen'])
            ->name('cashout.store');

        Route::get('/cash-out/receipt/{reference}', [CashOutController::class, 'receipt'])
            ->name('cashout.receipt');

        
        // F10: Transfer limits
        Route::get('/limits', [LimitController::class, 'edit'])
            ->name('limits.edit');

        Route::put('/limits', [LimitController::class, 'update'])
            ->middleware('throttle:5,1')
            ->name('limits.update');
        
        
        // F09: Scheduled transfers
        Route::get('/scheduled-transfers', [ScheduledTransferController::class, 'index'])
            ->name('scheduled.index');

        Route::get('/scheduled-transfers/create', [ScheduledTransferController::class, 'create'])
            ->name('scheduled.create');

        Route::post('/scheduled-transfers', [ScheduledTransferController::class, 'store'])
            ->middleware(['throttle:5,1', 'not.frozen'])
            ->name('scheduled.store');

        Route::delete('/scheduled-transfers/{scheduledTransfer}', [ScheduledTransferController::class, 'cancel'])
            ->middleware('throttle:5,1')
            ->name('scheduled.cancel');
    });

    Route::middleware('role:admin')->group(function () {
        Route::get('/admin', fn () => view('admin.dashboard'))->name('admin.dashboard');
        Route::get('/admin/freeze', [AdminFreezeController::class, 'index'])->name('admin.freeze.index');
        Route::post('/admin/freeze/{user}/approve', [AdminFreezeController::class, 'approve'])->name('admin.freeze.approve');
        Route::post('/admin/freeze/{user}/reject', [AdminFreezeController::class, 'reject'])->name('admin.freeze.reject');
        Route::get('/admin/verifications', [AdminVerificationController::class, 'index'])->name('admin.verification.index');
        Route::get('/admin/verifications/{verification}/document', [AdminVerificationController::class, 'document'])->name('admin.verification.document');
        Route::get('/admin/verifications/{verification}/file', [AdminVerificationController::class, 'file'])->name('admin.verification.file');
        Route::post('/admin/verifications/{verification}/approve', [AdminVerificationController::class, 'approve'])->name('admin.verification.approve');
        Route::post('/admin/verifications/{verification}/reject', [AdminVerificationController::class, 'reject'])->name('admin.verification.reject');
        // F19: Admin Dispute Review and Resolution
        Route::get('/admin/disputes', [AdminDisputeController::class, 'index'])
            ->name('admin.disputes.index');

        Route::post('/admin/disputes/{dispute}/approve', [AdminDisputeController::class, 'approve'])
            ->middleware('throttle:10,1')
            ->name('admin.disputes.approve');

        Route::post('/admin/disputes/{dispute}/reject', [AdminDisputeController::class, 'reject'])
            ->middleware('throttle:10,1')
            ->name('admin.disputes.reject');
        // F20: Admin transaction fee management
        Route::get('/admin/fee-rules', [AdminFeeRuleController::class, 'index'])
            ->name('admin.fee-rules.index');

        Route::post('/admin/fee-rules', [AdminFeeRuleController::class, 'store'])
            ->name('admin.fee-rules.store');

        Route::put('/admin/fee-rules/{feeRule}', [AdminFeeRuleController::class, 'update'])
            ->name('admin.fee-rules.update');

        Route::patch('/admin/fee-rules/{feeRule}/toggle', [AdminFeeRuleController::class, 'toggle'])
            ->name('admin.fee-rules.toggle');

        Route::delete('/admin/fee-rules/{feeRule}', [AdminFeeRuleController::class, 'destroy'])
            ->name('admin.fee-rules.destroy');
    });
});
