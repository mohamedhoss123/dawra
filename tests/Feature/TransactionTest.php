<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Transaction;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TransactionTest extends TestCase
{
    use RefreshDatabase;

    public function test_a_student_can_log_a_transaction(): void
    {
        $user = User::factory()->create();
        $category = Category::factory()->expense()->create();

        $this->actingAs($user)
            ->post('/transactions', [
                'type' => 'expense',
                'amount' => 123.45,
                'category_id' => $category->id,
                'description' => 'Metro to campus',
                'transaction_date' => now()->toDateString(),
                'payment_method' => 'wallet',
            ])
            ->assertRedirect(route('transactions.index'));

        $this->assertDatabaseHas('transactions', [
            'user_id' => $user->id,
            'category_id' => $category->id,
            'amount' => 123.45,
        ]);
    }

    public function test_the_transaction_type_filter_works(): void
    {
        $user = User::factory()->create();
        $category = Category::factory()->expense()->create();

        Transaction::factory()->forUser($user)->expense()->create([
            'category_id' => $category->id,
        ]);

        $this->actingAs($user)
            ->get('/transactions?type=expense')
            ->assertOk();
    }

    public function test_a_student_cannot_edit_another_students_transaction(): void
    {
        $user = User::factory()->create();
        $other = User::factory()->create();
        $transaction = Transaction::factory()->forUser($other)->create();

        $this->actingAs($user)
            ->get(route('transactions.edit', $transaction))
            ->assertForbidden();
    }
}
