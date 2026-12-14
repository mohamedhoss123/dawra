<?php

namespace Database\Factories;

use App\Enums\GoalStatus;
use App\Models\SavingsGoal;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<SavingsGoal>
 */
class SavingsGoalFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'user_id' => User::factory(),
            'name' => fake()->randomElement(['New laptop', 'Summer trip', 'Emergency fund', 'Camera']),
            'target_amount' => fake()->randomElement([3000, 5000, 8000, 12000]),
            'deadline' => now()->addMonths(fake()->numberBetween(2, 8))->toDateString(),
            'icon' => fake()->randomElement(['💻', '✈️', '🛟', '📷']),
            'color' => fake()->randomElement(['#0E7A5F', '#3B82F6', '#8B5CF6', '#F59E0B']),
            'status' => GoalStatus::Active,
        ];
    }

    public function completed(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => GoalStatus::Completed,
            'completed_at' => now(),
        ]);
    }
}
