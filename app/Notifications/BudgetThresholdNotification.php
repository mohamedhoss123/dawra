<?php

namespace App\Notifications;

use App\Models\Budget;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class BudgetThresholdNotification extends Notification
{
    use Queueable;

    public function __construct(
        public readonly Budget $budget,
        public readonly float $spent,
    ) {}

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
        $this->budget->loadMissing('category');

        $percent = (float) $this->budget->amount > 0
            ? round(($this->spent / (float) $this->budget->amount) * 100)
            : 100;

        return [
            'title' => __('ui.notifications.budget_title'),
            'body' => __('ui.notifications.budget_body', [
                'category' => $this->budget->category?->name ?? __('ui.categories.other'),
                'percent' => $percent,
                'spent' => money($this->spent),
                'budget' => money($this->budget->amount),
            ]),
            'url' => route('budgets.index'),
            'icon' => 'bi-pie-chart',
            'tone' => 'warning',
        ];
    }
}
