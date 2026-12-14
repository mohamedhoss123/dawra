<?php

namespace App\Console\Commands;

use App\Models\Bill;
use App\Notifications\BillDueNotification;
use Illuminate\Console\Command;

class SendBillReminders extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'dawra:send-reminders';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Send in-app reminders for bills due in the next three days';

    /**
     * Execute the console command.
     */
    public function handle(): int
    {
        $today = now()->startOfDay();
        $horizon = $today->copy()->addDays(3);

        $sent = 0;

        Bill::query()
            ->pending()
            ->whereDate('due_date', '<=', $horizon->toDateString())
            ->whereNull('reminded_on')
            ->with('user')
            ->chunkById(100, function ($bills) use ($today, &$sent): void {
                foreach ($bills as $bill) {
                    $bill->user->notify(new BillDueNotification($bill));
                    $bill->forceFill(['reminded_on' => $today->toDateString()])->save();
                    $sent++;
                }
            });

        $this->info("Sent {$sent} bill reminder(s).");

        return self::SUCCESS;
    }
}
