<?php

namespace Database\Factories;

use App\Enums\BillStatus;
use App\Enums\Recurrence;
use App\Models\Bill;
use App\Models\Category;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Bill>
 */
class BillFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'user_id' => User::factory(),
            'category_id' => Category::factory(),
            'name' => fake()->randomElement(['Internet', 'Mobile plan', 'Electricity', 'Spotify', 'Gym']),
            'amount' => fake()->randomElement([100, 150, 250, 400, 600]),
            'due_date' => now()->addDays(fake()->numberBetween(1, 20))->toDateString(),
            'recurrence' => fake()->randomElement([Recurrence::None, Recurrence::Monthly]),
            'status' => BillStatus::Pending,
        ];
    }

    public function paid(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => BillStatus::Paid,
            'paid_at' => now(),
        ]);
    }

    public function overdue(): static
    {
        return $this->state(fn (array $attributes) => [
            'due_date' => now()->subDays(3)->toDateString(),
        ]);
    }
}
