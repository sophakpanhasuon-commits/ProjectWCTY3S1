<?php // Open PHP tag.

namespace App\Services; // Service namespace for netting logic.

use App\Models\Person; // Import Person model.
use Illuminate\Support\Collection; // Import Collection type hint.

class PersonNettingService // Computes per-person balances grouped safely by currency.
{
    /**
     * Return per-currency net totals for a Person's open debts.
     * Positive = net lent to them; Negative = net borrowed from them.
     *
     * @return Collection<string, array{lent: float, borrowed: float, net: float}>
     */
    public function netByCurrency(Person $person): Collection // Aggregate open debts without mixing USD and KHR.
    {
        $debts = $person->debts() // Start relation query on the person's debts.
            ->where('status', '!=', 'settled') // Exclude already-settled debts from open netting.
            ->get(); // Execute query and fetch Debt models.

        return $debts->groupBy(fn ($debt) => strtoupper($debt->currency)) // Bucket debts by currency code (USD, KHR).
            ->map(function (Collection $group): array { // Compute summary numbers for each currency bucket.
                $lent = round((float) $group->where('direction', 'lent')->sum('remaining_amount'), 2); // Open amount owed to you.
                $borrowed = round((float) $group->where('direction', 'borrowed')->sum('remaining_amount'), 2); // Open amount you owe.

                return [ // Return structured summary for this currency.
                    'lent' => $lent, // Total lent in this currency.
                    'borrowed' => $borrowed, // Total borrowed in this currency.
                    'net' => round($lent - $borrowed, 2), // Positive = they net owe you; negative = you net owe them.
                ]; // End currency summary.
            }); // End map.
    } // End netByCurrency.
} // End PersonNettingService.