<?php

namespace Database\Seeders;

use App\Enums\BillStatus;
use App\Enums\GoalStatus;
use App\Enums\Recurrence;
use App\Models\Bill;
use App\Models\Budget;
use App\Models\Category;
use App\Models\SavingsGoal;
use App\Models\Transaction;
use App\Models\User;
use App\Notifications\BillDueNotification;
use App\Notifications\BudgetThresholdNotification;
use Carbon\CarbonInterface;
use Illuminate\Database\Seeder;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

class DemoSeeder extends Seeder
{
    /**
     * Build a rich, realistic demo account for presentations.
     */
    public function run(): void
    {
        DB::transaction(function (): void {
            $categories = Category::query()->get()->keyBy('slug');

            $user = User::query()->updateOrCreate(
                ['email' => config('dawra.demo_email', 'nour@dawra.app')],
                [
                    'name' => 'Nour Hassan',
                    'university' => 'Cairo University',
                    'monthly_income' => 6000,
                    'password' => 'password',
                    'locale' => 'en',
                ],
            );

            $user->transactions()->delete();
            $user->budgets()->delete();
            $user->bills()->delete();
            $user->savingsGoals()->delete();
            $user->notifications()->delete();

            $this->seedTransactions($user, $categories);
            $this->seedBudgets($user, $categories);
            $this->seedGoals($user);
            $this->seedBills($user, $categories);
        });
    }

    /**
     * @param  Collection<string, Category>  $categories
     */
    private function seedTransactions(User $user, $categories): void
    {
        $foodDescriptions = ['Koshary at Abou Tarek', 'Cafeteria lunch', 'Groceries from Metro', 'Coffee with friends', 'Sandwich on campus'];
        $transportDescriptions = ['Metro ticket', 'Uber to campus', 'Bus fare', 'Microbus ride'];
        $funDescriptions = ['Cinema with friends', 'PlayStation café', 'Nile corniche outing'];

        for ($offset = 2; $offset >= 0; $offset--) {
            $month = now()->startOfMonth()->subMonths($offset);
            $cutoff = $offset === 0 ? (int) now()->day : $month->daysInMonth;

            $this->createExpense($user, $categories['allowance'], 6000, $month->copy()->day(1), 'Monthly allowance from family', 'bank');

            if ($cutoff >= 2) {
                $this->createExpense($user, $categories['freelance'], $offset === 0 ? 800 : 1200, $month->copy()->day(2), 'Freelance design work', 'wallet');
            }

            for ($day = 1; $day <= $cutoff; $day++) {
                $date = $month->copy()->day($day);

                $this->createExpense(
                    $user,
                    $categories['food'],
                    40 + (($day * 7 + $offset * 13) % 60),
                    $date,
                    $foodDescriptions[$day % count($foodDescriptions)].' — '.$date->format('j M'),
                    'cash',
                );

                if ($day % 2 === 0) {
                    $this->createExpense(
                        $user,
                        $categories['transport'],
                        20 + (($day * 5 + $offset) % 25),
                        $date,
                        $transportDescriptions[$day % count($transportDescriptions)],
                        'wallet',
                    );
                }

                if ($day % 3 === 0) {
                    $this->createExpense($user, $categories['food'], 20 + (($day * 11) % 30), $date, 'Snack between lectures', 'cash');
                }
            }

            $fixedExpenses = [
                ['subscriptions', 79, 3, 'Spotify Student', 'card'],
                ['bills', 250, 5, 'Home internet', 'wallet'],
                ['health', 150, 9, 'Pharmacy — vitamins', 'cash'],
                ['education', 350, 14, 'Course book & printing', 'card'],
                ['shopping', $offset === 0 ? 650 : 550, $offset === 0 ? 4 : 18, 'Winter jacket', 'card'],
                ['fun', 250, $offset === 0 ? 3 : 25, $funDescriptions[$offset % count($funDescriptions)], 'cash'],
                ['other', 80, 22, 'Phone case & stationery', 'cash'],
            ];

            if ($offset > 0) {
                $fixedExpenses[] = ['subscriptions', 165, 12, 'Netflix', 'card'];
                $fixedExpenses[] = ['bills', 150, 15, 'Mobile plan', 'wallet'];
                $fixedExpenses[] = ['bills', 300, 20, 'Gym membership', 'card'];
            }

            foreach ($fixedExpenses as [$slug, $amount, $day, $description, $method]) {
                if ($day > $cutoff) {
                    continue;
                }

                $this->createExpense($user, $categories[$slug], $amount, $month->copy()->day($day), $description, $method);
            }
        }
    }

    private function createExpense(User $user, Category $category, float $amount, CarbonInterface $date, string $description, string $method): void
    {
        Transaction::query()->create([
            'user_id' => $user->id,
            'category_id' => $category->id,
            'type' => $category->type,
            'amount' => $amount,
            'description' => $description,
            'transaction_date' => $date->toDateString(),
            'payment_method' => $method,
        ]);
    }

    /**
     * @param  Collection<string, Category>  $categories
     */
    private function seedBudgets(User $user, $categories): void
    {
        $budgets = [
            'food' => 2000,
            'transport' => 600,
            'fun' => 800,
            'shopping' => 700,
            'bills' => 600,
            'subscriptions' => 300,
        ];

        for ($offset = 2; $offset >= 0; $offset--) {
            $period = now()->startOfMonth()->subMonths($offset);

            foreach ($budgets as $slug => $amount) {
                Budget::query()->create([
                    'user_id' => $user->id,
                    'category_id' => $categories[$slug]->id,
                    'period' => $period->toDateString(),
                    'amount' => $amount,
                    'alert_threshold' => 80,
                ]);
            }
        }

        $shoppingBudget = Budget::query()
            ->whereBelongsTo($user)
            ->where('category_id', $categories['shopping']->id)
            ->whereDate('period', now()->startOfMonth()->toDateString())
            ->first();

        if ($shoppingBudget !== null) {
            $shoppingBudget->update(['alert_sent_at' => now()]);
            $user->notify(new BudgetThresholdNotification($shoppingBudget, 650));
        }
    }

    private function seedGoals(User $user): void
    {
        $laptop = SavingsGoal::query()->create([
            'user_id' => $user->id,
            'name' => 'MacBook for graduation',
            'target_amount' => 12000,
            'deadline' => now()->addMonths(5)->toDateString(),
            'icon' => '💻',
            'color' => '#0E7A5F',
            'status' => GoalStatus::Active,
        ]);

        $laptop->contributions()->createMany([
            ['user_id' => $user->id, 'amount' => 2000, 'contributed_on' => now()->subMonths(2)->toDateString(), 'note' => 'Summer savings'],
            ['user_id' => $user->id, 'amount' => 1500, 'contributed_on' => now()->subMonth()->toDateString(), 'note' => 'Freelance income'],
            ['user_id' => $user->id, 'amount' => 1000, 'contributed_on' => now()->toDateString(), 'note' => 'This month'],
        ]);

        $trip = SavingsGoal::query()->create([
            'user_id' => $user->id,
            'name' => 'Dahab trip with friends',
            'target_amount' => 5000,
            'deadline' => now()->addMonths(3)->toDateString(),
            'icon' => '🏖️',
            'color' => '#3B82F6',
            'status' => GoalStatus::Active,
        ]);

        $trip->contributions()->createMany([
            ['user_id' => $user->id, 'amount' => 800, 'contributed_on' => now()->subMonth()->toDateString(), 'note' => 'Started early'],
            ['user_id' => $user->id, 'amount' => 500, 'contributed_on' => now()->toDateString(), 'note' => 'Monthly transfer'],
        ]);

        $emergency = SavingsGoal::query()->create([
            'user_id' => $user->id,
            'name' => 'Emergency fund',
            'target_amount' => 3000,
            'deadline' => null,
            'icon' => '🛟',
            'color' => '#F59E0B',
            'status' => GoalStatus::Completed,
            'completed_at' => now()->subMonth(),
        ]);

        $emergency->contributions()->createMany([
            ['user_id' => $user->id, 'amount' => 1000, 'contributed_on' => now()->subMonths(3)->toDateString(), 'note' => null],
            ['user_id' => $user->id, 'amount' => 1000, 'contributed_on' => now()->subMonths(2)->toDateString(), 'note' => null],
            ['user_id' => $user->id, 'amount' => 1000, 'contributed_on' => now()->subMonth()->toDateString(), 'note' => null],
        ]);
    }

    /**
     * @param  Collection<string, Category>  $categories
     */
    private function seedBills(User $user, $categories): void
    {
        $internet = Bill::query()->create([
            'user_id' => $user->id,
            'category_id' => $categories['bills']->id,
            'name' => 'Home internet',
            'amount' => 250,
            'due_date' => now()->startOfMonth()->addDays(7)->toDateString(),
            'recurrence' => Recurrence::Monthly,
            'status' => BillStatus::Pending,
        ]);

        Bill::query()->create([
            'user_id' => $user->id,
            'category_id' => $categories['bills']->id,
            'name' => 'Mobile plan',
            'amount' => 150,
            'due_date' => now()->startOfMonth()->addDays(14)->toDateString(),
            'recurrence' => Recurrence::Monthly,
            'status' => BillStatus::Pending,
        ]);

        Bill::query()->create([
            'user_id' => $user->id,
            'category_id' => $categories['subscriptions']->id,
            'name' => 'Spotify Student',
            'amount' => 79,
            'due_date' => now()->startOfMonth()->addDays(19)->toDateString(),
            'recurrence' => Recurrence::Monthly,
            'status' => BillStatus::Pending,
        ]);

        $gym = Bill::query()->create([
            'user_id' => $user->id,
            'category_id' => $categories['bills']->id,
            'name' => 'Gym membership',
            'amount' => 300,
            'due_date' => now()->subDays(2)->toDateString(),
            'recurrence' => Recurrence::Monthly,
            'status' => BillStatus::Pending,
        ]);

        foreach ([1, 2] as $monthsAgo) {
            $paidAt = now()->subMonths($monthsAgo)->startOfMonth()->addDays(4);

            Bill::query()->create([
                'user_id' => $user->id,
                'category_id' => $categories['bills']->id,
                'name' => 'Home internet',
                'amount' => 250,
                'due_date' => $paidAt->toDateString(),
                'recurrence' => Recurrence::Monthly,
                'status' => BillStatus::Paid,
                'paid_at' => $paidAt,
            ]);
        }

        $user->notify(new BillDueNotification($gym));
        $user->notify(new BillDueNotification($internet));

        $internet->update(['reminded_on' => now()->toDateString()]);
        $gym->update(['reminded_on' => now()->toDateString()]);
    }
}
