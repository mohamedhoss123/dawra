<?php

namespace Database\Factories;

use App\Models\Budget;
use App\Models\Category;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Budget>
 */
class BudgetFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'user_id' => User::factory(),
            'category_id' => Category::factory(),
            'period' => now()->startOfMonth()->toDateString(),
            'amount' => fake()->randomElement([500, 750, 1000, 1500, 2000]),
            'alert_threshold' => 80,
        ];
    }

    public function forMonth(\DateTimeInterface $month): static
    {
        return $this->state(fn (array $attributes) => [
            'period' => $month->format('Y-m-01'),
        ]);
    }
}
