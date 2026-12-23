<?php // Open PHP tag.

namespace App\Http\Controllers; // HTTP controllers namespace.

use App\Models\TontineGroup; // Import TontineGroup Eloquent model.
use Illuminate\Http\RedirectResponse; // Return type for POST/redirect actions.
use Illuminate\Http\Request; // Incoming HTTP request.
use Illuminate\Support\Facades\DB; // Import DB facade for atomic group + member creation.
use Illuminate\View\View; // Blade view return type.

class TontineGroupController extends Controller // Manages តុងទីន (Tontine) cycles and round contribution statuses.
{
    public function index(): View // Handle GET /tontines.
    {
        $userId = auth()->id(); // Current authenticated user ID.

        $groups = TontineGroup::query() // Query tontine groups where user is owner OR member.
            ->where(function ($query) use ($userId) { // Group OR conditions safely.
                $query->where('owner_id', $userId) // Owner can always view their cycle.
                    ->orWhereHas('members', fn ($q) => $q->where('user_id', $userId)); // Invited/joined members can view.
            }) // End where closure.
            ->with(['owner', 'members.user', 'contributions']) // Eager-load relations to prevent N+1 queries.
            ->latest() // Newest cycles first.
            ->get(); // Execute query.

        return view('tontines.index', compact('groups')); // Render Tontine Cycles view.
    } // End index.

    public function store(Request $request): RedirectResponse // Handle POST /tontines.
    {
        $validated = $request->validate([ // Validate new tontine cycle inputs.
            'name' => ['required', 'string', 'max:255'], // Cycle name (e.g., "Office តុងទីន 2026").
            'contribution_amount' => ['required', 'numeric', 'min:0.01'], // Amount per member per round.
            'currency' => ['required', 'in:USD,KHR'], // Supported currency code.
            'total_rounds' => ['required', 'integer', 'min:2', 'max:60'], // Total number of rounds.
            'interest_or_bid_rate' => ['nullable', 'numeric', 'min:0', 'max:100'], // Optional bid/interest rate.
        ]); // End validation.

        DB::transaction(function () use ($validated): void { // Create group and register owner as round-1 member atomically.
            $group = TontineGroup::create([ // Insert new tontine cycle.
                'owner_id' => auth()->id(), // Always assign creator as owner.
                'name' => $validated['name'], // Cycle title.
                'contribution_amount' => $validated['contribution_amount'], // Per-round contribution.
                'currency' => $validated['currency'], // USD or KHR.
                'total_rounds' => $validated['total_rounds'], // Total rounds.
                'current_round' => 1, // Start at round 1.
                'interest_or_bid_rate' => (float) ($validated['interest_or_bid_rate'] ?? 0), // Default rate to 0.
                'status' => 'active', // Initial active lifecycle status.
            ]); // End TontineGroup::create.

            $group->members()->create([ // Add the owner as member #1 so payout order has a baseline.
                'user_id' => auth()->id(), // Owner's user ID.
                'payout_order' => 1, // First payout slot.
                'role' => 'owner', // Explicit role marker.
            ]); // End member create.
        }); // End transaction.

        return redirect()->route('tontines.index')->with('success', 'Tontine cycle created.'); // PRG redirect.
    } // End store.

    public function updateContributionStatus(Request $request, TontineGroup $group, int $memberId): RedirectResponse // Toggle Paid / Late / Unpaid.
    {
        $this->authorize('update', $group); // Enforce TontineGroupPolicy: only owner/authorized manager can mutate.

        $validated = $request->validate([ // Validate allowed status values.
            'round_number' => ['required', 'integer', 'min:1', 'max:' . $group->total_rounds], // Valid round index.
            'status' => ['required', 'in:paid,late,unpaid'], // Allowed checklist states.
        ]); // End validation.

        $member = $group->members()->where('id', $memberId)->firstOrFail(); // Ensure member belongs to THIS group.

        $group->contributions()->updateOrCreate( // Upsert contribution status for (group, member, round).
            [ // Lookup key.
                'tontine_member_id' => $member->id, // Target member row.
                'round_number' => $validated['round_number'], // Target round.
            ], // End lookup key.
            [ // Values to persist.
                'status' => $validated['status'], // 'paid', 'late', or 'unpaid'.
                'amount' => $group->contribution_amount, // Snapshot contribution amount.
                'paid_at' => $validated['status'] === 'paid' ? now()->toDateString() : null, // Stamp date when paid.
            ] // End values.
        ); // End updateOrCreate.

        return back()->with('success', 'Contribution status updated.'); // Flash feedback.
    } // End updateContributionStatus.
} // End TontineGroupController.