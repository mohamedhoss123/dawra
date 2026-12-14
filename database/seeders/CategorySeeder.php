<?php

namespace Database\Seeders;

use App\Enums\TransactionType;
use App\Models\Category;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    /**
     * Seed the system-wide income and expense categories.
     */
    public function run(): void
    {
        $categories = [
            ['food', 'Food & Drinks', 'طعام ومشروبات', '🍔', '#F97316', TransactionType::Expense, 1],
            ['transport', 'Transport', 'مواصلات', '🚌', '#3B82F6', TransactionType::Expense, 2],
            ['housing', 'Housing & Rent', 'سكن وإيجار', '🏠', '#8B5CF6', TransactionType::Expense, 3],
            ['education', 'Education', 'تعليم', '📚', '#06B6D4', TransactionType::Expense, 4],
            ['health', 'Health', 'صحة', '💊', '#EF4444', TransactionType::Expense, 5],
            ['shopping', 'Shopping', 'تسوق', '🛍️', '#EC4899', TransactionType::Expense, 6],
            ['fun', 'Fun & Entertainment', 'ترفيه', '🎮', '#F59E0B', TransactionType::Expense, 7],
            ['bills', 'Bills & Utilities', 'فواتير ومرافق', '🧾', '#64748B', TransactionType::Expense, 8],
            ['subscriptions', 'Subscriptions', 'اشتراكات', '📱', '#14B8A6', TransactionType::Expense, 9],
            ['other', 'Other', 'أخرى', '✨', '#94A3B8', TransactionType::Expense, 10],
            ['allowance', 'Allowance', 'مصروف', '💰', '#10B981', TransactionType::Income, 11],
            ['salary', 'Salary', 'راتب', '💼', '#0E7A5F', TransactionType::Income, 12],
            ['freelance', 'Freelance', 'عمل حر', '🧑‍💻', '#6366F1', TransactionType::Income, 13],
            ['gift', 'Gift', 'هدية', '🎁', '#F43F5E', TransactionType::Income, 14],
        ];

        foreach ($categories as [$slug, $nameEn, $nameAr, $icon, $color, $type, $sortOrder]) {
            Category::query()->updateOrCreate(
                ['slug' => $slug],
                [
                    'name_en' => $nameEn,
                    'name_ar' => $nameAr,
                    'icon' => $icon,
                    'color' => $color,
                    'type' => $type,
                    'sort_order' => $sortOrder,
                ],
            );
        }
    }
}
