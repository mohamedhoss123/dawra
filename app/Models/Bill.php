<?php

namespace App\Models;

use App\Enums\BillStatus;
use App\Enums\Recurrence;
use Carbon\CarbonInterface;
use Database\Factories\BillFactory;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Bill extends Model
{
    /** @use HasFactory<BillFactory> */
    use HasFactory;

    protected $fillable = [
        'user_id',
        'category_id',
        'transaction_id',
        'name',
        'amount',
        'due_date',
        'recurrence',
        'status',
        'paid_at',
        'reminded_on',
        'notes',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'amount' => 'decimal:2',
            'due_date' => 'date',
            'recurrence' => Recurrence::class,
            'status' => BillStatus::class,
            'paid_at' => 'datetime',
            'reminded_on' => 'date',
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
     * @return BelongsTo<Transaction, $this>
     */
    public function transaction(): BelongsTo
    {
        return $this->belongsTo(Transaction::class);
    }

    /**
     * @param  Builder<Bill>  $query
     * @return Builder<Bill>
     */
    public function scopePending(Builder $query): Builder
    {
        return $query->where('status', BillStatus::Pending);
    }

    /**
     * @param  Builder<Bill>  $query
     * @return Builder<Bill>
     */
    public function scopePaid(Builder $query): Builder
    {
        return $query->where('status', BillStatus::Paid);
    }

    /**
     * @param  Builder<Bill>  $query
     * @return Builder<Bill>
     */
    public function scopeDueBetween(Builder $query, CarbonInterface $from, CarbonInterface $to): Builder
    {
        return $query->whereBetween('due_date', [$from->toDateString(), $to->toDateString()]);
    }

    protected function isOverdue(): Attribute
    {
        return Attribute::get(
            fn (): bool => $this->status === BillStatus::Pending && $this->due_date->isPast() && ! $this->due_date->isToday(),
        );
    }

    protected function daysUntilDue(): Attribute
    {
        return Attribute::get(
            fn (): int => (int) now()->startOfDay()->diffInDays($this->due_date->startOfDay(), false),
        );
    }
}
