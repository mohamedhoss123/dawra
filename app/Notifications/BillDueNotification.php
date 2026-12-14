<?php

namespace App\Notifications;

use App\Models\Bill;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class BillDueNotification extends Notification
{
    use Queueable;

    public function __construct(public readonly Bill $bill) {}

    /**
     * @return array<int, string>
     */
    public function via(object $notifiable): array
    {
        return ['database'];
    }

    /**
     * @return array<string, string>
     */
    public function toDatabase(object $notifiable): array
    {
        $days = (int) now()->startOfDay()->diffInDays($this->bill->due_date->startOfDay(), false);

        $title = match (true) {
            $days < 0 => __('ui.notifications.bill_overdue_title'),
            $days === 0 => __('ui.notifications.bill_today_title'),
            default => __('ui.notifications.bill_due_title'),
        };

        $body = match (true) {
            $days < 0 => __('ui.notifications.bill_overdue_body', [
                'name' => $this->bill->name,
                'amount' => money($this->bill->amount),
                'days' => abs($days),
            ]),
            $days === 0 => __('ui.notifications.bill_today_body', [
                'name' => $this->bill->name,
                'amount' => money($this->bill->amount),
            ]),
            default => __('ui.notifications.bill_due_body', [
                'name' => $this->bill->name,
                'amount' => money($this->bill->amount),
                'days' => $days,
            ]),
        };

        return [
            'title' => $title,
            'body' => $body,
            'url' => route('bills.index'),
            'icon' => 'bi-receipt',
            'tone' => $days < 0 ? 'danger' : 'warning',
        ];
    }
}
