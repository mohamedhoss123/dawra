<?php

namespace Database\Factories;

use App\Models\GoalContribution;
use App\Models\SavingsGoal;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<GoalContribution>
 */
class GoalContributionFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'savings_goal_id' => SavingsGoal::factory(),
            'user_id' => User::factory(),
            'amount' => fake()->randomFloat(2, 100, 1000),
            'contributed_on' => now()->toDateString(),
            'note' => fake()->optional()->sentence(3),
        ];
    }
}
