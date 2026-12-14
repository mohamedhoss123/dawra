<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreBillRequest;
use App\Http\Requests\UpdateBillRequest;
use App\Models\Bill;
use App\Models\Category;
use App\Services\BillService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class BillController extends Controller
{
    public function __construct(private readonly BillService $billService) {}

    public function index(Request $request): View
    {
        $pending = $request->user()
            ->bills()
            ->with('category')
            ->pending()
            ->orderBy('due_date')
            ->get();

        return view('bills.index', [
            'pendingBills' => $pending,
            'paidBills' => $request->user()
                ->bills()
                ->with('category')
                ->paid()
                ->orderByDesc('paid_at')
                ->limit(10)
                ->get(),
            'totalPending' => (float) $pending->sum('amount'),
            'overdueCount' => $pending->filter(fn (Bill $bill): bool => $bill->is_overdue)->count(),
            'dueSoonCount' => $pending
                ->filter(fn (Bill $bill): bool => $bill->days_until_due >= 0 && $bill->days_until_due <= 7)
                ->count(),
        ]);
    }

    public function create(): View
    {
        return view('bills.create', [
            'bill' => new Bill([
                'due_date' => now()->addWeek()->toDateString(),
                'recurrence' => 'none',
            ]),
            'categories' => Category::query()->expense()->orderBy('sort_order')->get(),
        ]);
    }

    public function store(StoreBillRequest $request): RedirectResponse
    {
        $request->user()->bills()->create($request->validated());

        return redirect()
            ->route('bills.index')
            ->with('status', __('ui.bills.created'));
    }

    public function edit(Bill $bill): View
    {
        Gate::authorize('update', $bill);

        return view('bills.edit', [
            'bill' => $bill,
            'categories' => Category::query()->expense()->orderBy('sort_order')->get(),
        ]);
    }

    public function update(UpdateBillRequest $request, Bill $bill): RedirectResponse
    {
        Gate::authorize('update', $bill);

        $bill->update($request->validated());

        return redirect()
            ->route('bills.index')
            ->with('status', __('ui.bills.updated'));
    }

    public function markPaid(Bill $bill): RedirectResponse
    {
        Gate::authorize('update', $bill);

        $this->billService->markPaid($bill);

        return redirect()
            ->route('bills.index')
            ->with('status', __('ui.bills.paid_status', ['name' => $bill->name]));
    }

    public function destroy(Bill $bill): RedirectResponse
    {
        Gate::authorize('delete', $bill);

        $bill->delete();

        return redirect()
            ->route('bills.index')
            ->with('status', __('ui.bills.deleted'));
    }
}
