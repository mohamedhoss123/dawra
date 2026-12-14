<?php

namespace App\Http\Controllers;

use App\Enums\TransactionType;
use App\Http\Controllers\Concerns\ResolvesMonth;
use App\Http\Requests\StoreTransactionRequest;
use App\Http\Requests\UpdateTransactionRequest;
use App\Models\Category;
use App\Models\Transaction;
use App\Models\User;
use App\Services\BudgetAlertService;
use App\Services\FinanceSummary;
use Carbon\CarbonImmutable;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class TransactionController extends Controller
{
    use ResolvesMonth;

    public function __construct(
        private readonly FinanceSummary $summary,
        private readonly BudgetAlertService $budgetAlerts,
    ) {}

    public function index(Request $request): View
    {
        $filters = $this->validateFilters($request);
        $month = $this->resolveMonth($filters['month'] ?? null);

        $transactions = $this->filteredQuery($request, $filters, $month)
            ->orderByDesc('transaction_date')
            ->orderByDesc('id')
            ->paginate(12)
            ->withQueryString();

        return view('transactions.index', [
            'transactions' => $transactions,
            'categories' => Category::query()->orderBy('sort_order')->orderBy('name_en')->get(),
            'filters' => $filters,
            'month' => $month,
            'snapshot' => $this->summary->snapshot($request->user(), $month),
        ]);
    }

    public function create(): View
    {
        return view('transactions.create', [
            'categories' => $this->categoryOptions(),
            'transaction' => new Transaction([
                'transaction_date' => now()->toDateString(),
                'payment_method' => 'cash',
                'type' => 'expense',
            ]),
        ]);
    }

    public function store(StoreTransactionRequest $request): RedirectResponse
    {
        $transaction = $request->user()->transactions()->create($request->validated());

        $this->budgetAlerts->check($transaction);

        return redirect()
            ->route('transactions.index')
            ->with('status', __('ui.transactions.created'));
    }

    public function edit(Transaction $transaction): View
    {
        Gate::authorize('update', $transaction);

        return view('transactions.edit', [
            'transaction' => $transaction,
            'categories' => $this->categoryOptions(),
        ]);
    }

    public function update(UpdateTransactionRequest $request, Transaction $transaction): RedirectResponse
    {
        Gate::authorize('update', $transaction);

        $transaction->update($request->validated());

        $this->budgetAlerts->check($transaction);

        return redirect()
            ->route('transactions.index')
            ->with('status', __('ui.transactions.updated'));
    }

    public function destroy(Transaction $transaction): RedirectResponse
    {
        Gate::authorize('delete', $transaction);

        $transaction->delete();

        return redirect()
            ->route('transactions.index')
            ->with('status', __('ui.transactions.deleted'));
    }

    public function export(Request $request): StreamedResponse
    {
        $filters = $this->validateFilters($request);
        $month = $this->resolveMonth($filters['month'] ?? null);

        $transactions = $this->filteredQuery($request, $filters, $month)
            ->orderBy('transaction_date')
            ->orderBy('id')
            ->get();

        $filename = 'dawra-transactions-'.$month->format('Y-m').'.csv';

        return response()->streamDownload(function () use ($transactions): void {
            $output = fopen('php://output', 'w');

            if ($output === false) {
                return;
            }

            fwrite($output, "\xEF\xBB\xBF");

            fputcsv($output, [
                __('ui.transactions.export.date'),
                __('ui.transactions.export.type'),
                __('ui.transactions.export.category'),
                __('ui.transactions.export.description'),
                __('ui.transactions.export.method'),
                __('ui.transactions.export.amount'),
            ]);

            foreach ($transactions as $transaction) {
                $description = (string) ($transaction->description ?? '');

                if ($description !== '' && in_array($description[0], ['=', '+', '-', '@'], true)) {
                    $description = "'".$description;
                }

                fputcsv($output, [
                    $transaction->transaction_date->toDateString(),
                    $transaction->type->label(),
                    $transaction->category?->name ?? '',
                    $description,
                    $transaction->payment_method->label(),
                    number_format((float) $transaction->amount, 2, '.', ''),
                ]);
            }

            fclose($output);
        }, $filename, [
            'Content-Type' => 'text/csv; charset=UTF-8',
        ]);
    }

    /**
     * @return array<string, mixed>
     */
    private function validateFilters(Request $request): array
    {
        return $request->validate([
            'month' => ['nullable', 'date_format:Y-m'],
            'type' => ['nullable', Rule::enum(TransactionType::class)],
            'category' => ['nullable', 'integer'],
            'q' => ['nullable', 'string', 'max:100'],
        ]);
    }

    /**
     * @param  array<string, mixed>  $filters
     * @return HasMany<Transaction, User>
     */
    private function filteredQuery(Request $request, array $filters, CarbonImmutable $month): HasMany
    {
        $query = $request->user()
            ->transactions()
            ->with('category')
            ->forMonth($month);

        if (! empty($filters['type'])) {
            $query->where('type', $filters['type']);
        }

        if (! empty($filters['category'])) {
            $query->where('category_id', $filters['category']);
        }

        if (! empty($filters['q'])) {
            $escaped = str_replace(['\\', '%', '_'], ['\\\\', '\\%', '\\_'], $filters['q']);
            $query->where('description', 'like', '%'.$escaped.'%');
        }

        return $query;
    }

    /**
     * @return array{expense: Collection<int, Category>, income: Collection<int, Category>}
     */
    private function categoryOptions(): array
    {
        return [
            'expense' => Category::query()->expense()->orderBy('sort_order')->get(),
            'income' => Category::query()->income()->orderBy('sort_order')->get(),
        ];
    }
}
