<?php

namespace App\Http\Controllers;

use App\Models\Debt;
use App\Models\Person;
use App\Services\DebtCalculationService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class DebtController extends Controller
{
    public function index(): View
    {
        $debts = Debt::query()
            ->where('user_id', auth()->id())
            ->with(['person', 'repayments' => fn ($q) => $q->latest('paid_at')])
            ->latest()
            ->get();

        $people = Person::query()
            ->where('user_id', auth()->id())
            ->orderBy('name')
            ->get();

        return view('debts.index', compact('debts', 'people'));
    }

    public function store(Request $request, DebtCalculationService $calc): RedirectResponse
    {
        $validated = $request->validate([
            'person_id' => [
                'required',
                Rule::exists('people', 'id')->where('user_id', auth()->id()),
            ],
            'direction' => ['required', 'in:lent,borrowed'],
            'principal_amount' => ['required', 'numeric', 'min:0.01'],
            'interest_rate' => ['nullable', 'numeric', 'min:0', 'max:100'],
            'flat_interest_amount' => ['nullable', 'numeric', 'min:0'],
            'currency' => ['required', 'in:USD,KHR'],
            'due_date' => ['nullable', 'date'],
            'notes' => ['nullable', 'string', 'max:1000'],
        ]);

        $interestRate = (float) ($validated['interest_rate'] ?? 0);
        $flatInterest = isset($validated['flat_interest_amount']) && $validated['flat_interest_amount'] !== ''
            ? (float) $validated['flat_interest_amount']
            : null;

        $totals = $calc->computeInitialTotals(
            (float) $validated['principal_amount'],
            $interestRate,
            $flatInterest
        );

        Debt::create([
            'user_id' => auth()->id(),
            'person_id' => $validated['person_id'],
            'direction' => $validated['direction'],
            'principal_amount' => $validated['principal_amount'],
            'interest_rate' => $interestRate,
            'interest_amount' => $totals['interest_amount'],
            'total_amount' => $totals['total_amount'],
            'remaining_amount' => $totals['remaining_amount'],
            'currency' => $validated['currency'],
            'due_date' => $validated['due_date'] ?? null,
            'status' => 'unpaid',
            'notes' => $validated['notes'] ?? null,
        ]);

        return redirect()->route('debts.index')->with('success', 'Debt entry recorded.');
    }
}