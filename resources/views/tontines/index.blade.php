@extends('layouts.app') {{-- Reuse TallyLedger warm-stone shell --}}

@section('title', 'Tontine Cycles (តុងទីន)') {{-- Browser tab title --}}

@section('content') {{-- Main content start --}}
<div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-6"> {{-- Page header --}}
    <div> {{-- Title block --}}
        <h1 class="text-2xl font-bold tracking-tight text-[#141917]">Tontine Cycles (តុងទីន)</h1> {{-- Heading --}}
        <p class="text-sm text-[#5C6460]">Active rounds, payout order, and member contribution checklists.</p> {{-- Subtitle --}}
    </div> {{-- End title block --}}
</div> {{-- End header --}}

{{-- Create Tontine Cycle Form --}}
<div class="bg-white border border-[#E5E1D8] rounded-[14px] p-5 mb-6"> {{-- Card --}}
    <h2 class="font-semibold text-base text-[#141917] mb-4">Start New តុងទីន Cycle</h2> {{-- Card heading --}}

    <form method="POST" action="{{ route('tontines.store') }}" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-4"> {{-- Form grid --}}
        @csrf {{-- CSRF protection --}}

        <div> {{-- Cycle name --}}
            <label class="block text-xs font-medium text-[#5C6460] mb-1">Cycle Name</label> {{-- Label --}}
            <input type="text" name="name" value="{{ old('name') }}" required placeholder="Phnom Penh Team"
                   class="w-full px-3 py-2 rounded-lg border border-[#E5E1D8] text-sm"> {{-- Input --}}
        </div> {{-- End name --}}

        <div> {{-- Contribution amount --}}
            <label class="block text-xs font-medium text-[#5C6460] mb-1">Per Round Amount</label> {{-- Label --}}
            <input type="number" step="0.01" min="0.01" name="contribution_amount" value="{{ old('contribution_amount') }}" required
                   class="w-full px-3 py-2 rounded-lg border border-[#E5E1D8] text-sm font-mono tabular-nums"> {{-- Input --}}
        </div> {{-- End amount --}}

        <div> {{-- Currency --}}
            <label class="block text-xs font-medium text-[#5C6460] mb-1">Currency</label> {{-- Label --}}
            <select name="currency" class="w-full px-3 py-2 rounded-lg border border-[#E5E1D8] text-sm bg-white"> {{-- Select --}}
                <option value="USD" @selected(old('currency') === 'USD')>USD ($)</option> {{-- USD --}}
                <option value="KHR" @selected(old('currency') === 'KHR')>KHR (៛)</option> {{-- KHR --}}
            </select> {{-- End select --}}
        </div> {{-- End currency --}}

        <div> {{-- Total rounds --}}
            <label class="block text-xs font-medium text-[#5C6460] mb-1">Total Rounds</label> {{-- Label --}}
            <input type="number" min="2" max="60" name="total_rounds" value="{{ old('total_rounds', 6) }}" required
                   class="w-full px-3 py-2 rounded-lg border border-[#E5E1D8] text-sm font-mono tabular-nums"> {{-- Input --}}
        </div> {{-- End rounds --}}

        <div> {{-- Bid/interest rate --}}
            <label class="block text-xs font-medium text-[#5C6460] mb-1">Bid / Interest (%)</label> {{-- Label --}}
            <input type="number" step="0.01" min="0" max="100" name="interest_or_bid_rate" value="{{ old('interest_or_bid_rate', 0) }}"
                   class="w-full px-3 py-2 rounded-lg border border-[#E5E1D8] text-sm font-mono tabular-nums"> {{-- Input --}}
        </div> {{-- End rate --}}

        <div class="sm:col-span-2 lg:col-span-5 flex justify-end"> {{-- Submit row --}}
            <button type="submit" class="bg-[#14453D] text-white px-5 py-2 rounded-lg text-sm font-medium hover:bg-[#0f352f]"> {{-- CTA --}}
                + Create Cycle
            </button> {{-- End button --}}
        </div> {{-- End submit row --}}
    </form> {{-- End form --}}
</div> {{-- End card --}}

{{-- Active Cycles List --}}
<div class="space-y-5"> {{-- Stack cycles --}}
    @forelse ($groups as $group) {{-- Loop user-accessible groups --}}
        @php // Compute current round summary counts from persisted contributions.
            $round = $group->current_round ?? 1; // Active round number.
            $roundRows = $group->contributions->where('round_number', $round); // Contributions for active round.
            $paidCount = $roundRows->where('status', 'paid')->count(); // Paid count.
            $lateCount = $roundRows->where('status', 'late')->count(); // Late count.
            $canManage = auth()->user()?->can('update', $group) ?? false; // Policy check for UI controls.
        @endphp {{-- End PHP --}}

        <div class="bg-white border border-[#E5E1D8] rounded-[14px] p-5"> {{-- Cycle card --}}
            <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-3 pb-4 border-b border-[#E5E1D8]"> {{-- Header --}}
                <div> {{-- Title & meta --}}
                    <div class="flex items-center gap-2"> {{-- Name + round pill --}}
                        <h2 class="font-semibold text-lg text-[#141917]">{{ $group->name }}</h2> {{-- Cycle name --}}
                        <span class="px-2.5 py-0.5 rounded-full text-xs font-mono bg-[#FAF9F6] border border-[#E5E1D8]"> {{-- Round badge --}}
                            Round {{ $round }} of {{ $group->total_rounds }}
                        </span> {{-- End badge --}}
                    </div> {{-- End title row --}}
                    <p class="text-xs text-[#5C6460] mt-1 font-mono tabular-nums"> {{-- Financial summary --}}
                        Contribution: {{ \App\Services\CurrencyFormatter::format($group->contribution_amount, $group->currency) }}
                        · Bid/Interest: {{ $group->interest_or_bid_rate }}%
                        · Owner: {{ $group->owner->name ?? 'Owner' }}
                    </p> {{-- End summary --}}
                </div> {{-- End title & meta --}}

                <div class="flex items-center gap-2 text-xs font-mono tabular-nums"> {{-- Summary counts --}}
                    <span class="px-2.5 py-1 rounded-full bg-[#CCFBF1] text-[#0F766E]">Paid: {{ $paidCount }}</span> {{-- Paid --}}
                    <span class="px-2.5 py-1 rounded-full bg-[#FEE2E2] text-[#B91C1C]">Late: {{ $lateCount }}</span> {{-- Late --}}
                </div> {{-- End counts --}}
            </div> {{-- End header --}}

            <div class="mt-4 divide-y divide-[#E5E1D8]"> {{-- Member checklist --}}
                @foreach ($group->members as $member) {{-- Loop members --}}
                    @php // Find this member's contribution status for the active round.
                        $contrib = $roundRows->firstWhere('tontine_member_id', $member->id); // Match member.
                        $currentStatus = $contrib?->status ?? 'unpaid'; // Default to unpaid.
                    @endphp {{-- End PHP --}}

                    <div class="py-3 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3"> {{-- Member row --}}
                        <div> {{-- Member identity --}}
                            <div class="text-sm font-medium text-[#141917]"> {{-- Name --}}
                                #{{ $member->payout_order }} · {{ $member->user->name ?? 'Member #' . $member->user_id }}
                            </div> {{-- End name --}}
                            <div class="text-xs text-[#5C6460]">Role: {{ ucfirst($member->role) }}</div> {{-- Role --}}
                        </div> {{-- End identity --}}

                        <div class="flex items-center gap-2"> {{-- Status badge + owner action --}}
                            <span class="px-2.5 py-0.5 rounded-full text-xs font-medium {{ match($currentStatus) {
                                'paid' => 'bg-[#CCFBF1] text-[#0F766E]',
                                'late' => 'bg-[#FEE2E2] text-[#B91C1C]',
                                default => 'bg-[#FEF3C7] text-[#B45309]',
                            } }}"> {{-- Status pill --}}
                                {{ ucfirst($currentStatus) }}
                            </span> {{-- End pill --}}

                            @if ($canManage) {{-- Only show mutation controls if TontineGroupPolicy allows --}}
                                <form method="POST" action="{{ route('tontines.status', [$group, $member->id]) }}" class="flex items-center gap-1.5"> {{-- Toggle form --}}
                                    @csrf {{-- CSRF --}}
                                    <input type="hidden" name="round_number" value="{{ $round }}"> {{-- Current round --}}
                                    <select name="status" class="px-2 py-1 rounded border border-[#E5E1D8] text-xs bg-white"> {{-- Status select --}}
                                        <option value="unpaid" @selected($currentStatus === 'unpaid')>Unpaid</option> {{-- Unpaid --}}
                                        <option value="paid" @selected($currentStatus === 'paid')>Paid</option> {{-- Paid --}}
                                        <option value="late" @selected($currentStatus === 'late')>Late</option> {{-- Late --}}
                                    </select> {{-- End select --}}
                                    <button type="submit" class="px-2.5 py-1 rounded bg-[#14453D] text-white text-xs font-medium hover:bg-[#0f352f]"> {{-- Save --}}
                                        Update
                                    </button> {{-- End button --}}
                                </form> {{-- End form --}}
                            @endif {{-- End policy guard --}}
                        </div> {{-- End controls --}}
                    </div> {{-- End row --}}
                @endforeach {{-- End members loop --}}
            </div> {{-- End checklist --}}
        </div> {{-- End cycle card --}}
    @empty {{-- Empty state --}}
        <div class="bg-white border border-[#E5E1D8] rounded-[14px] p-8 text-center text-sm text-[#5C6460]"> {{-- Empty card --}}
            No តុងទីន cycles yet. Create one above to start tracking rounds. {{-- Prompt --}}
        </div> {{-- End empty card --}}
    @endforelse {{-- End groups loop --}}
</div> {{-- End stack --}}
@endsection {{-- End content --}}