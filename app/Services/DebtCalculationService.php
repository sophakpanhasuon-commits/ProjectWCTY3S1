<?php // Open PHP tag.

namespace App\Services; // Place inside App\Services so controllers can type-hint it.

use App\Models\Debt; // Import Debt Eloquent model.
use App\Models\Repayment; // Import Repayment Eloquent model.
use Illuminate\Support\Facades\DB; // Import DB facade for atomic transactions.

class DebtCalculationService // Encapsulates flat interest math and transactional repayment syncing.
{
    /**
     * Compute flat interest and initial totals when creating a Debt.
     *
     * @return array{interest_amount: float, total_amount: float, remaining_amount: float}
     */
    public function computeInitialTotals(float $principal, float $interestRate, ?float $flatInterestAmount = null): array // Calculate starting debt figures.
    {
        $interestAmount = $flatInterestAmount !== null // Check if the user entered an explicit flat interest amount.
            ? round($flatInterestAmount, 2) // Use the agreed flat amount rounded to 2 decimal places.
            : round($principal * ($interestRate / 100), 2); // Otherwise compute simple flat interest from percentage rate.

        $totalAmount = round($principal + $interestAmount, 2); // Total owed = principal plus agreed interest.

        return [ // Return explicit keys matching the debts table columns.
            'interest_amount' => $interestAmount, // Persisted interest portion.
            'total_amount' => $totalAmount, // Persisted total debt amount.
            'remaining_amount' => $totalAmount, // Initially, nothing has been repaid yet.
        ]; // End return array.
    } // End computeInitialTotals.

    /**
     * Record a repayment inside a DB transaction and sync Debt balance/status.
     */
    public function recordRepayment(Debt $debt, float $amount, string $paidAt, ?string $note = null): Repayment // Persist a payment safely.
    {
        return DB::transaction(function () use ($debt, $amount, $paidAt, $note): Repayment { // Run reads/writes atomically.
            $lockedDebt = Debt::query()->lockForUpdate()->findOrFail($debt->id); // Lock the row to prevent race conditions.

            $appliedAmount = min($amount, (float) $lockedDebt->remaining_amount); // Cap payment at remaining balance so it can't overpay.

            $repayment = Repayment::create([ // Insert the audit record into repayments table.
                'debt_id' => $lockedDebt->id, // Link repayment to the locked debt.
                'amount' => round($appliedAmount, 2), // Store rounded applied amount.
                'paid_at' => $paidAt, // Store payment date.
                'note' => $note, // Store optional note/reference.
            ]); // End Repayment::create.

            $this->syncBalance($lockedDebt); // Recalculate remaining_amount and status from DB repayments.

            return $repayment; // Return the newly created Repayment model.
        }); // End transaction closure.
    } // End recordRepayment.

    /**
     * Recalculate remaining_amount and status from persisted repayments.
     */
    public function syncBalance(Debt $debt): Debt // Single source of truth for debt balance & status.
    {
        $paidTotal = (float) $debt->repayments()->sum('amount'); // Sum all repayments directly in SQL.
        $remaining = max(0.0, round((float) $debt->total_amount - $paidTotal, 2)); // Clamp remaining balance at 0.00.

        $status = match (true) { // Derive lifecycle status from payment totals.
            $remaining <= 0.0 => 'settled', // Fully paid off.
            $paidTotal > 0.0 => 'partial', // Some money paid, balance still open.
            default => 'unpaid', // No repayments recorded yet.
        }; // End status match.

        $debt->update([ // Persist updated balance and status on the debt row.
            'remaining_amount' => $remaining, // Updated remaining amount.
            'status' => $status, // Updated status enum value.
        ]); // End update.

        return $debt->fresh(); // Reload and return fresh model state.
    } // End syncBalance.
} // End DebtCalculationService.