<?php

namespace App\Models;

use App\Enums\GoalStatus;
use Database\Factories\SavingsGoalFactory;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class SavingsGoal extends Model
{
    /** @use HasFactory<SavingsGoalFactory> */
    use HasFactory;

    protected $fillable = [
        'user_id',
        'name',
        'target_amount',
        'deadline',
        'icon',
        'color',
        'status',
        'completed_at',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'target_amount' => 'decimal:2',
            'deadline' => 'date',
            'status' => GoalStatus::class,
            'completed_at' => 'datetime',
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
     * @return HasMany<GoalContribution, $this>
     */
    public function contributions(): HasMany
    {
        return $this->hasMany(GoalContribution::class);
    }

    protected function savedAmount(): Attribute
    {
        return Attribute::get(function (): float {
            if (isset($this->attributes['contributions_sum_amount'])) {
                return (float) $this->attributes['contributions_sum_amount'];
            }

            return (float) $this->contributions()->sum('amount');
        });
    }

    protected function progress(): Attribute
    {
        return Attribute::get(function (): float {
            if ((float) $this->target_amount <= 0) {
                return 0;
            }

            return round(min(100, ($this->saved_amount / (float) $this->target_amount) * 100), 1);
        });
    }

    protected function remaining(): Attribute
    {
        return Attribute::get(fn (): float => max(0, (float) $this->target_amount - $this->saved_amount));
    }

    protected function isCompleted(): Attribute
    {
        return Attribute::get(fn (): bool => $this->status === GoalStatus::Completed);
    }

    protected function daysLeft(): Attribute
    {
        return Attribute::get(
            fn (): ?int => $this->deadline?->isFuture() ? (int) now()->startOfDay()->diffInDays($this->deadline, false) : null,
        );
    }

    protected function monthlyNeeded(): Attribute
    {
        return Attribute::get(function (): ?float {
            if (! $this->deadline || $this->is_completed) {
                return null;
            }

            $months = max(1, (int) ceil(now()->startOfDay()->diffInMonths($this->deadline, false) + 0.01));

            return round($this->remaining / $months, 2);
        });
    }

    /**
     * Mark the goal as completed once its saved amount reaches the target.
     */
    public function syncCompletion(): void
    {
        if ($this->status === GoalStatus::Cancelled) {
            return;
        }

        $saved = (float) $this->contributions()->sum('amount');
        $target = (float) $this->target_amount;

        if ($saved >= $target && $this->status !== GoalStatus::Completed) {
            $this->update([
                'status' => GoalStatus::Completed,
                'completed_at' => now(),
            ]);
        } elseif ($saved < $target && $this->status === GoalStatus::Completed) {
            $this->update([
                'status' => GoalStatus::Active,
                'completed_at' => null,
            ]);
        }
    }
}
