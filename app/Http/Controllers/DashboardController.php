<?php // Open PHP tag.

namespace App\Http\Controllers; // HTTP controllers namespace.

use App\Models\Debt; // Import Debt model for summary queries.
use App\Models\Person; // Import Person model for contact count.
use Illuminate\View\View; // Blade view return type.

class DashboardController extends Controller // Feeds real, user-scoped metrics to the Overview dashboard.
{
    public function index(): View // Handle GET /.
    {
        $userId = auth()->id(); // Cache authenticated user ID once for clean scoping.

        $openDebts = Debt::query() // Query open debts owned by this user.
            ->where('user_id', $userId) // Enforce ownership boundary.
            ->where('status', '!=', 'settled') // Exclude already-settled debts.
            ->with('person') // Eager-load person to avoid N+1 queries.
            ->get(); // Execute query.

        $totalsByCurrency = $openDebts // Group open balances separately by USD and KHR.
            ->groupBy(fn (Debt $debt) => strtoupper($debt->currency)) // Bucket by currency code.
            ->map(function ($group) { // Compute lent, borrowed, and net per currency.
                $lent = round((float) $group->where('direction', 'lent')->sum('remaining_amount'), 2); // Owed to user.
                $borrowed = round((float) $group->where('direction', 'borrowed')->sum('remaining_amount'), 2); // User owes.

                return [ // Structured per-currency summary.
                    'lent' => $lent, // Total lent.
                    'borrowed' => $borrowed, // Total borrowed.
                    'net' => round($lent - $borrowed, 2), // Net balance.
                ]; // End array.
            }); // End map.

        $attentionDebts = $openDebts // Filter debts that are overdue or due within 7 days.
            ->filter(function (Debt $debt) { // Check due_date presence and window.
                if (! $debt->due_date) { // Skip debts without a deadline.
                    return false; // Exclude.
                } // End guard.

                return $debt->due_date->lte(now()->addDays(7)); // Include past-due and due within 7 days.
            }) // End filter.
            ->sortBy('due_date') // Earliest / most overdue first.
            ->values(); // Re-index collection keys.

        $recentDebts = Debt::query() // Fetch recent ledger entries for the table.
            ->where('user_id', $userId) // Scope to current user.
            ->with(['person', 'repayments']) // Eager-load relations for progress bars.
            ->latest() // Newest records first.
            ->limit(8) // Keep dashboard table concise.
            ->get(); // Execute query.

        $peopleCount = Person::query() // Count contacts owned by user.
            ->where('user_id', $userId) // Scope to current user.
            ->count(); // SQL COUNT(*).

        return view('dashboard', compact( // Pass computed data to Blade.
            'totalsByCurrency', // USD/KHR lent, borrowed, net.
            'attentionDebts', // Due-soon & overdue strip items.
            'recentDebts', // Recent ledger rows.
            'peopleCount' // Total contact count.
        )); // End view().
    } // End index.
    public function statement(): View // Render clean @media print statement.
    {
        $userId = auth()->id(); // Current user ID.

        $debts = Debt::query() // Load debts for printable ledger.
            ->where('user_id', $userId) // Enforce ownership.
            ->with(['person', 'repayments' => fn ($q) => $q->latest('paid_at')]) // Eager-load contact & history.
            ->latest() // Newest first.
            ->get(); // Execute query.

        return view('statement', compact('debts')); // Return print view.
    } // End statement.
} // End DashboardController.