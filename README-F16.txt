F16 - Transaction History Search and Filtering

Files in this patch:
1. app/Http/Controllers/TransactionHistoryController.php
2. resources/views/transactions/index.blade.php
3. routes/web.php (manual route addition below)
4. resources/views/layout.blade.php (manual navigation link below)

IMPORTANT DATA SCOPE
The uploaded project currently has a bill_payments table and BillPayment model,
but no general transactions table/model was included. This implementation
therefore lists the signed-in customer's existing bill payment records and
uses biller.type as the transaction type. It does not invent a separate ledger
table. When the teammate's shared transaction ledger is ready, this feature
should be switched to that agreed schema so transfers/deposits/withdrawals
also appear.

INSTALL
- Copy the controller and Blade view to the matching paths in your project.
- Add the route below inside the existing auth + role:customer group in routes/web.php:

    use App\Http\Controllers\TransactionHistoryController;

    Route::get('/transactions', [TransactionHistoryController::class, 'index'])
        ->name('transactions.index');

  Put the use statement with the other controller imports at the top.

- In resources/views/layout.blade.php, inside the customer navigation section,
  add:

    <a href="{{ route('transactions.index') }}">Transactions</a>

- Do not run migrate:fresh. No migration is required for this version.

VERIFY
1. Run: php artisan route:list --name=transactions
2. Run: php artisan view:clear
3. Open: http://127.0.0.1:8000/transactions while logged in as a customer.
4. Test reference search, date range, min/max amount, type, clear filters,
   and pagination.

If the app uses an older Laravel version without the @selected Blade directive,
replace @selected(condition) with:
    {{ condition ? 'selected' : '' }}
