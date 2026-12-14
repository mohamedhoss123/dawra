<?php

namespace App\Services;

use App\Enums\TransactionType;
use App\Models\Budget;
use App\Models\Transaction;
use App\Notifications\BudgetThresholdNotification;

class BudgetAlertService
{
    /**
     * Notify the user once per budget period when spending crosses its threshold.
     */
    public function check(Transaction $transaction): void
    {
        if ($transaction->type !== TransactionType::Expense || $transaction->category_id === null) {
            return;
        }

        $period = $transaction->transaction_date->copy()->startOfMonth();

        $budget = Budget::query()
            ->whereBelongsTo($transaction->user)
            ->where('category_id', $transaction->category_id)
            ->whereDate('period', $period->toDateString())
            ->first();

        if ($budget === null || $budget->alert_sent_at !== null) {
            return;
        }

        $spent = (float) Transaction::query()
            ->whereBelongsTo($transaction->user)
            ->where('category_id', $transaction->category_id)
            ->expense()
            ->forMonth($period)
            ->sum('amount');

        $threshold = ((float) $budget->amount * $budget->alert_threshold) / 100;

        if ($spent < $threshold) {
            return;
        }

        $transaction->user->notify(new BudgetThresholdNotification($budget, $spent));
        $budget->update(['alert_sent_at' => now()]);
    }
}
