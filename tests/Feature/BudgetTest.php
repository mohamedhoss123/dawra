<?php

namespace Tests\Feature;

use App\Models\Budget;
use App\Models\Category;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class BudgetTest extends TestCase
{
    use RefreshDatabase;

    public function test_saving_the_same_budget_twice_updates_it(): void
    {
        $user = User::factory()->create();
        $category = Category::factory()->expense()->create();

        $payload = [
            'category_id' => $category->id,
            'amount' => 500,
            'period' => now()->format('Y-m'),
            'alert_threshold' => 80,
        ];

        $this->actingAs($user)->post('/budgets', $payload)->assertRedirect();
        $this->actingAs($user)->post('/budgets', [...$payload, 'amount' => 750])->assertRedirect();

        $this->assertDatabaseCount('budgets', 1);
        $this->assertDatabaseHas('budgets', [
            'user_id' => $user->id,
            'category_id' => $category->id,
            'amount' => 750,
        ]);
    }

    public function test_last_months_budgets_can_be_copied(): void
    {
        $user = User::factory()->create();
        $category = Category::factory()->expense()->create();

        Budget::factory()->create([
            'user_id' => $user->id,
            'category_id' => $category->id,
            'period' => now()->subMonthNoOverflow()->startOfMonth()->toDateString(),
            'amount' => 600,
        ]);

        $this->actingAs($user)
            ->post('/budgets/copy-last-month', ['month' => now()->format('Y-m')])
            ->assertRedirect();

        $this->assertDatabaseHas('budgets', [
            'user_id' => $user->id,
            'category_id' => $category->id,
            'amount' => 600,
        ]);
    }
}
