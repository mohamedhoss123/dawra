<?php

namespace App\Services;

use App\Enums\BillStatus;
use App\Enums\PaymentMethod;
use App\Enums\TransactionType;
use App\Models\Bill;
use App\Models\Transaction;
use Carbon\CarbonImmutable;
use Illuminate\Support\Facades\DB;

class BillService
{
    public function __construct(private readonly BudgetAlertService $budgetAlerts) {}

    /**
     * Mark a bill as paid, record the expense, and roll a recurring bill forward.
     */
    public function markPaid(Bill $bill): Bill
    {
        return DB::transaction(function () use ($bill): Bill {
            $bill = Bill::query()
                ->whereKey($bill->getKey())
                ->lockForUpdate()
                ->firstOrFail();

            if ($bill->status === BillStatus::Paid) {
                return $bill;
            }

            $transaction = Transaction::query()->create([
                'user_id' => $bill->user_id,
                'category_id' => $bill->category_id,
                'type' => TransactionType::Expense,
                'amount' => $bill->amount,
                'description' => $bill->name,
                'transaction_date' => now()->toDateString(),
                'payment_method' => PaymentMethod::Cash,
            ]);

            $bill->update([
                'status' => BillStatus::Paid,
                'paid_at' => now(),
                'transaction_id' => $transaction->getKey(),
            ]);

            $this->createNextOccurrence($bill);
            $this->budgetAlerts->check($transaction);

            return $bill->refresh();
        });
    }

    private function createNextOccurrence(Bill $bill): ?Bill
    {
        $nextDate = $bill->recurrence->nextDate(
            CarbonImmutable::parse($bill->due_date->toDateString()),
        );

        if ($nextDate === null) {
            return null;
        }

        $alreadyExists = Bill::query()
            ->whereBelongsTo($bill->user)
            ->where('name', $bill->name)
            ->whereDate('due_date', $nextDate->toDateString())
            ->exists();

        if ($alreadyExists) {
            return null;
        }

        return Bill::query()->create([
            'user_id' => $bill->user_id,
            'category_id' => $bill->category_id,
            'name' => $bill->name,
            'amount' => $bill->amount,
            'due_date' => $nextDate->toDateString(),
            'recurrence' => $bill->recurrence,
            'status' => BillStatus::Pending,
            'notes' => $bill->notes,
        ]);
    }
}
