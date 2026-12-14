<?php

namespace App\Models;

use Carbon\CarbonInterface;
use Database\Factories\BudgetFactory;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Budget extends Model
{
    /** @use HasFactory<BudgetFactory> */
    use HasFactory;

    protected $fillable = [
        'user_id',
        'category_id',
        'period',
        'amount',
        'alert_threshold',
        'alert_sent_at',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'period' => 'date',
            'amount' => 'decimal:2',
            'alert_threshold' => 'integer',
            'alert_sent_at' => 'datetime',
        ];
    }

    /**
     * @return BelongsTo<User, $this>
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * @return BelongsTo<Category, $this>
     */
    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    /**
     * @param  Builder<Budget>  $query
     * @return Builder<Budget>
     */
    public function scopeForPeriod(Builder $query, CarbonInterface $period): Builder
    {
        return $query->whereDate('period', $period->copy()->startOfMonth()->toDateString());
    }

    /**
     * Amount spent in this budget's category during its period.
     */
    protected function spentAmount(): Attribute
    {
        return Attribute::get(function (): float {
            if (isset($this->attributes['spent_amount'])) {
                return (float) $this->attributes['spent_amount'];
            }

            return (float) Transaction::query()
                ->whereBelongsTo($this->user)
                ->where('category_id', $this->category_id)
                ->expense()
                ->whereBetween('transaction_date', [
                    $this->period->copy()->startOfMonth()->toDateString(),
                    $this->period->copy()->endOfMonth()->toDateString(),
                ])
                ->sum('amount');
        });
    }

    protected function progress(): Attribute
    {
        return Attribute::get(function (): float {
            if ((float) $this->amount <= 0) {
                return 0;
            }

            return round(min(100, ($this->spent_amount / (float) $this->amount) * 100), 1);
        });
    }

    protected function remaining(): Attribute
    {
        return Attribute::get(fn (): float => max(0, (float) $this->amount - $this->spent_amount));
    }

    protected function isExceeded(): Attribute
    {
        return Attribute::get(fn (): bool => $this->spent_amount > (float) $this->amount);
    }
}
