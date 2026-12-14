<?php

namespace Tests\Feature;

use App\Models\Bill;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class AssistantTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        // Keep the suite offline; individual tests turn the model on.
        config()->set('dawra.ai.enabled', false);
        config()->set('dawra.ai.key', null);
    }

    public function test_the_assistant_answers_from_the_students_numbers(): void
    {
        $user = User::factory()->withIncome(6000)->create();

        $response = $this->actingAs($user)
            ->postJson('/assistant', ['message' => 'How much can I spend today?']);

        $response->assertOk()
            ->assertJsonStructure(['reply']);

        $this->assertStringContainsString('EGP', $response->json('reply'));
        $this->assertStringContainsString('today', $response->json('reply'));
    }

    public function test_the_assistant_checks_affordability(): void
    {
        $user = User::factory()->withIncome(6000)->create();

        $response = $this->actingAs($user)
            ->postJson('/assistant', ['message' => 'Can I afford 100 EGP tonight?']);

        $response->assertOk();
        $this->assertStringContainsString('100', $response->json('reply'));
    }

    public function test_the_assistant_reports_overdue_bills(): void
    {
        $user = User::factory()->create();

        Bill::factory()->create([
            'user_id' => $user->id,
            'name' => 'Home internet',
            'amount' => 250,
            'due_date' => now()->subDays(2)->toDateString(),
        ]);

        $response = $this->actingAs($user)
            ->postJson('/assistant', ['message' => 'What bills are due?']);

        $response->assertOk();
        $this->assertStringContainsString('overdue', $response->json('reply'));
        $this->assertStringContainsString('Home internet', $response->json('reply'));
    }

    public function test_the_assistant_answers_in_arabic(): void
    {
        $user = User::factory()->arabic()->create();

        $response = $this->actingAs($user)
            ->postJson('/assistant', ['message' => 'كم يمكنني أن أصرف اليوم؟']);

        $response->assertOk();
        $this->assertStringContainsString('بأمان', $response->json('reply'));
    }

    public function test_the_message_is_required(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)
            ->postJson('/assistant', [])
            ->assertStatus(422);
    }

    public function test_opencode_phrases_the_answer_when_enabled(): void
    {
        config()->set('dawra.ai.enabled', true);
        config()->set('dawra.ai.key', 'test-key');

        Http::fake([
            'opencode.ai/*' => Http::response([
                'choices' => [['message' => ['content' => 'OpenCode answer']]],
            ]),
        ]);

        $user = User::factory()->withIncome(6000)->create();

        $response = $this->actingAs($user)
            ->postJson('/assistant', ['message' => 'How much can I spend today?']);

        $response->assertOk()->assertJson(['reply' => 'OpenCode answer']);

        Http::assertSent(function ($request): bool {
            return str_contains($request->url(), '/v1/chat/completions')
                && $request['model'] === 'deepseek-v4.1-flash'
                && $request->hasHeader('x-opencode-session')
                && str_contains($request['messages'][0]['content'], 'Safe to spend today');
        });
    }

    public function test_it_falls_back_when_opencode_fails(): void
    {
        config()->set('dawra.ai.enabled', true);
        config()->set('dawra.ai.key', 'test-key');

        Http::fake([
            'opencode.ai/*' => Http::response(['error' => 'nope'], 500),
        ]);

        $user = User::factory()->withIncome(6000)->create();

        $response = $this->actingAs($user)
            ->postJson('/assistant', ['message' => 'How much can I spend today?']);

        $response->assertOk();
        $this->assertStringContainsString('today', $response->json('reply'));
    }
}
