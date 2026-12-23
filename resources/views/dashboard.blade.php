@extends('layouts.app') {{-- Reuse TallyLedger warm-stone layout --}}

@section('title', 'Overview') {{-- Browser tab title --}}

@section('content') {{-- Main content start --}}
@php // Use the logged-in user's preferred currency as the primary Bento display currency.
    $primaryCurrency = strtoupper(auth()->user()->preferred_currency ?? 'USD'); // Fallback to USD.
    $primary = $totalsByCurrency->get($primaryCurrency, ['lent' => 0, 'borrowed' => 0, 'net' => 0]); // Safe default array.
@endphp {{-- End PHP --}}

<div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-6"> {{-- Page header --}}
    <div> {{-- Title block --}}
        <h1 class="text-2xl font-bold tracking-tight text-[#141917]">Overview</h1> {{-- Heading --}}
        <p class="text-sm text-[#5C6460]">Net position, urgent deadlines, and recent ledger activity.</p> {{-- Subtitle --}}
    </div> {{-- End title block --}}

    <div class="flex items-center gap-2"> {{-- Quick actions --}}
        <a href="{{ route('people.index') }}" class="px-3.5 py-2 rounded-lg bg-white border border-[#E5E1D8] text-sm font-medium text-[#141917] hover:bg-[#FAF9F6]"> {{-- Secondary link --}}
            Contacts ({{ $peopleCount }})
        </a> {{-- End link --}}
        <a href="{{ route('debts.index') }}" class="px-4 py-2 rounded-lg bg-[#14453D] text-white text-sm font-medium hover:bg-[#0f352f]"> {{-- Primary CTA --}}
            + Record Entry
        </a> {{-- End CTA --}}
    </div> {{-- End quick actions --}}
</div> {{-- End header --}}

{{-- Hero Bento Row --}}
<div class="grid grid-cols-1 md:grid-cols-4 gap-4 mb-6"> {{-- 1 hero + 3 metric cards --}}
    <div class="bg-white border border-[#E5E1D8] rounded-[14px] p-5"> {{-- Net balance card --}}
        <div class="text-xs text-[#5C6460] mb-1">Net Balance ({{ $primaryCurrency }})</div> {{-- Label --}}
        <div class="text-2xl font-bold font-mono tabular-nums text-[#141917]"> {{-- Monospace figure --}}
            {{ ($primary['net'] >= 0 ? '+' : '-') . \App\Services\CurrencyFormatter::format(abs($primary['net']), $primaryCurrency) }} {{-- Signed net --}}
        </div> {{-- End figure --}}
        <div class="text-xs mt-1.5 text-[#5C6460]"> {{-- Context line --}}
            {{ $primary['net'] > 0 ? 'You are net owed' : ($primary['net'] < 0 ? 'You are net owing' : 'Balanced') }} {{-- Direction summary --}}
        </div> {{-- End context --}}
    </div> {{-- End card --}}

    <div class="bg-white border border-[#E5E1D8] rounded-[14px] p-5"> {{-- Owed to you --}}
        <div class="text-xs text-[#5C6460] mb-1">Owed to You</div> {{-- Label --}}
        <div class="text-2xl font-bold font-mono tabular-nums text-[#0F766E]"> {{-- Emerald tint text --}}
            {{ \App\Services\CurrencyFormatter::format($primary['lent'], $primaryCurrency) }} {{-- Formatted lent --}}
        </div> {{-- End figure --}}
        <div class="text-xs mt-1.5 text-[#5C6460]">Open lent principal + interest</div> {{-- Note --}}
    </div> {{-- End card --}}

    <div class="bg-white border border-[#E5E1D8] rounded-[14px] p-5"> {{-- You owe --}}
        <div class="text-xs text-[#5C6460] mb-1">You Owe</div> {{-- Label --}}
        <div class="text-2xl font-bold font-mono tabular-nums text-[#B45309]"> {{-- Amber tint text --}}
            {{ \App\Services\CurrencyFormatter::format($primary['borrowed'], $primaryCurrency) }} {{-- Formatted borrowed --}}
        </div> {{-- End figure --}}
        <div class="text-xs mt-1.5 text-[#5C6460]">Open borrowed balance</div> {{-- Note --}}
    </div> {{-- End card --}}

    <div class="bg-white border border-[#E5E1D8] rounded-[14px] p-5"> {{-- Attention count --}}
        <div class="text-xs text-[#5C6460] mb-1">Due Soon / Overdue</div> {{-- Label --}}
        <div class="text-2xl font-bold font-mono tabular-nums text-[#B91C1C]"> {{-- Alert text --}}
            {{ $attentionDebts->count() }} items {{-- Count --}}
        </div> {{-- End figure --}}
        <div class="text-xs mt-1.5 text-[#5C6460]">Within 7 days or past due</div> {{-- Note --}}
    </div> {{-- End card --}}
</div> {{-- End Bento row --}}

{{-- Secondary Currency Breakdown (if user has both USD and KHR open) --}}
@if ($totalsByCurrency->count() > 1) {{-- Show extra currencies without cluttering single-currency users --}}
    <div class="bg-white border border-[#E5E1D8] rounded-[14px] p-4 mb-6 flex flex-wrap items-center justify-between gap-3 text-xs font-mono tabular-nums"> {{-- Strip --}}
        <span class="font-sans font-medium text-[#5C6460]">Other Open Currencies:</span> {{-- Label --}}
        <div class="flex flex-wrap gap-4"> {{-- Currency pills --}}
            @foreach ($totalsByCurrency as $code => $summary) {{-- Loop currencies --}}
                @continue($code === $primaryCurrency) {{-- Already shown in Bento cards --}}
                <span class="px-2.5 py-1 rounded-lg bg-[#FAF9F6] border border-[#E5E1D8]"> {{-- Pill --}}
                    {{ $code }}: Lent {{ \App\Services\CurrencyFormatter::format($summary['lent'], $code) }} · Borrowed {{ \App\Services\CurrencyFormatter::format($summary['borrowed'], $code) }}
                </span> {{-- End pill --}}
            @endforeach {{-- End loop --}}
        </div> {{-- End pills --}}
    </div> {{-- End strip --}}
@endif {{-- End conditional --}}

{{-- Priority Attention Strip --}}
@if ($attentionDebts->isNotEmpty()) {{-- Only render when urgent items exist --}}
    <div class="mb-6"> {{-- Section wrapper --}}
        <h2 class="text-sm font-semibold text-[#141917] mb-3">Due Soon &amp; Overdue</h2> {{-- Section title --}}
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4"> {{-- Attention cards --}}
            @foreach ($attentionDebts->take(3) as $debt) {{-- Top 3 most urgent --}}
                @php $isOverdue = $debt->due_date->isPast(); @endphp {{-- Check overdue state --}}
                <div class="bg-white border border-[#E5E1D8] rounded-[14px] p-4 flex items-start justify-between gap-3"> {{-- Card --}}
                    <div> {{-- Info --}}
                        <div class="font-semibold text-sm text-[#141917]">{{ $debt->person->name }}</div> {{-- Contact --}}
                        <div class="text-xs text-[#5C6460] mt-0.5">{{ $debt->notes ?: ucfirst($debt->direction) }}</div> {{-- Reason --}}
                        <div class="font-mono tabular-nums text-sm font-semibold mt-2"> {{-- Remaining --}}
                            {{ \App\Services\CurrencyFormatter::format($debt->remaining_amount, $debt->currency) }}
                        </div> {{-- End amount --}}
                    </div> {{-- End info --}}
                    <span class="px-2.5 py-0.5 rounded-full text-[11px] font-medium {{ $isOverdue ? 'bg-[#FEE2E2] text-[#B91C1C]' : 'bg-[#FEF3C7] text-[#B45309]' }}"> {{-- Aging badge --}}
                        {{ $isOverdue ? 'Overdue' : 'Due soon' }}
                    </span> {{-- End badge --}}
                </div> {{-- End card --}}
            @endforeach {{-- End loop --}}
        </div> {{-- End grid --}}
    </div> {{-- End wrapper --}}
@endif {{-- End conditional --}}

{{-- Recent Ledger Activity --}}
<div class="bg-white border border-[#E5E1D8] rounded-[14px] overflow-hidden"> {{-- Table card --}}
    <div class="px-5 py-4 border-b border-[#E5E1D8] flex items-center justify-between"> {{-- Card header --}}
        <h2 class="font-semibold text-base text-[#141917]">Recent Ledger Activity</h2> {{-- Title --}}
        <a href="{{ route('debts.index') }}" class="text-xs font-medium text-[#14453D] hover:underline">View all</a> {{-- Link --}}
    </div> {{-- End header --}}

    <div class="overflow-x-auto"> {{-- Responsive scroll --}}
        <table class="w-full text-left border-collapse text-sm"> {{-- Table --}}
            <thead class="bg-[#FAF9F6] border-b border-[#E5E1D8] text-[11px] uppercase tracking-wider text-[#5C6460]"> {{-- Header --}}
                <tr> {{-- Columns --}}
                    <th class="py-3 px-4">Person</th> {{-- Contact --}}
                    <th class="py-3 px-4">Direction</th> {{-- Lent/Borrowed --}}
                    <th class="py-3 px-4">Progress</th> {{-- Paid vs total --}}
                    <th class="py-3 px-4 text-right">Remaining</th> {{-- Balance --}}
                </tr> {{-- End row --}}
            </thead> {{-- End thead --}}
            <tbody class="divide-y divide-[#E5E1D8]"> {{-- Rows --}}
                @forelse ($recentDebts as $debt) {{-- Loop recent debts --}}
                    @php // Calculate repayment progress percentage safely.
                        $total = max(0.01, (float) $debt->total_amount); // Avoid division by zero.
                        $paid = max(0.0, $total - (float) $debt->remaining_amount); // Amount repaid so far.
                        $pct = min(100, round(($paid / $total) * 100)); // Clamp percentage to 0..100.
                    @endphp {{-- End PHP --}}
                    <tr class="hover:bg-[#FAF9F6]/60"> {{-- Row --}}
                        <td class="py-3 px-4"> {{-- Person --}}
                            <div class="font-semibold text-[#141917]">{{ $debt->person->name }}</div> {{-- Name --}}
                            <div class="text-xs text-[#5C6460]">{{ $debt->notes ?: 'No note' }}</div> {{-- Note --}}
                        </td> {{-- End cell --}}
                        <td class="py-3 px-4"> {{-- Direction --}}
                            <span class="px-2.5 py-0.5 rounded-full text-xs font-medium {{ $debt->direction === 'lent' ? 'bg-[#CCFBF1] text-[#0F766E]' : 'bg-[#FEF3C7] text-[#B45309]' }}"> {{-- Pill --}}
                                {{ ucfirst($debt->direction) }}
                            </span> {{-- End pill --}}
                        </td> {{-- End cell --}}
                        <td class="py-3 px-4 w-48"> {{-- Progress bar --}}
                            <div class="w-full h-2 rounded-full bg-[#F3F1EC] overflow-hidden"> {{-- Track --}}
                                <div class="h-full bg-[#14453D]" style="width: {{ $pct }}%"></div> {{-- Fill --}}
                            </div> {{-- End track --}}
                            <div class="text-[11px] font-mono tabular-nums text-[#5C6460] mt-1">{{ $pct }}% repaid</div> {{-- Caption --}}
                        </td> {{-- End cell --}}
                        <td class="py-3 px-4 text-right font-mono tabular-nums font-semibold text-[#141917]"> {{-- Remaining --}}
                            {{ \App\Services\CurrencyFormatter::format($debt->remaining_amount, $debt->currency) }}
                        </td> {{-- End cell --}}
                    </tr> {{-- End row --}}
                @empty {{-- Empty state --}}
                    <tr> {{-- Row --}}
                        <td colspan="4" class="py-8 px-4 text-center text-[#5C6460]">No entries yet. Start by adding a contact and recording a debt.</td> {{-- Message --}}
                    </tr> {{-- End row --}}
                @endforelse {{-- End loop --}}
            </tbody> {{-- End tbody --}}
        </table> {{-- End table --}}
    </div> {{-- End scroll --}}
</div> {{-- End card --}}
@endsection {{-- End content --}}