<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AuthTest extends TestCase
{
    use RefreshDatabase;

    public function test_a_student_can_register_without_monthly_income(): void
    {
        $this->post('/register', [
            'name' => 'New Student',
            'email' => 'new@dawra.app',
            'university' => 'Cairo University',
            'password' => 'password123',
            'password_confirmation' => 'password123',
        ])->assertRedirect(route('dashboard'));

        $user = User::query()->where('email', 'new@dawra.app')->firstOrFail();

        $this->assertSame(0.0, (float) $user->monthly_income);
        $this->get('/dashboard')->assertOk();
    }
}
