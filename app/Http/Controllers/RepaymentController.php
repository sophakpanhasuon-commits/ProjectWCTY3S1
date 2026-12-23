<?php

namespace App\Http\Controllers;

use App\Models\Debt;
use App\Services\DebtCalculationService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class RepaymentController extends Controller
{
    public function store(Request $request, Debt $debt, DebtCalculationService $calc): RedirectResponse
    {
        abort_unless($debt->user_id === auth()->id(), 403);

        $validated = $request->validate([
            'amount' => ['required', 'numeric', 'min:0.01'],
            'paid_at' => ['required', 'date'],
            'note' => ['nullable', 'string', 'max:500'],
        ]);

        $calc->recordRepayment(
            $debt,
            (float) $validated['amount'],
            $validated['paid_at'],
            $validated['note'] ?? null
        );

        return back()->with('success', 'Repayment logged and balance updated.');
    }
}