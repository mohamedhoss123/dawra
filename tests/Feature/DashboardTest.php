<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DashboardTest extends TestCase
{
    use RefreshDatabase;

    public function test_guests_are_redirected_to_login(): void
    {
        $this->get('/dashboard')->assertRedirect('/login');
    }

    public function test_a_student_sees_the_dashboard(): void
    {
        $user = User::factory()->withIncome(6000)->create();

        $this->actingAs($user)
            ->get('/dashboard')
            ->assertOk()
            ->assertSee(__('ui.dashboard.safe_to_spend'))
            ->assertSee(__('ui.dashboard.recent_transactions'));
    }

    public function test_the_dashboard_renders_in_arabic_with_rtl(): void
    {
        $user = User::factory()->arabic()->create();

        $this->actingAs($user)
            ->get('/dashboard')
            ->assertOk()
            ->assertSee('dir="rtl"', false)
            ->assertSee('الآمن للإنفاق اليوم');
    }
}
