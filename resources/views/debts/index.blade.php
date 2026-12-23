@extends('layouts.app') {{-- Reuse shared layout --}}

@section('title', 'All Records') {{-- Page title --}}

@section('content') {{-- Start content --}}
<div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-6"> {{-- Header --}}
    <div> {{-- Heading --}}
        <h1 class="text-2xl font-bold tracking-tight text-[#141917]">Debt &amp; Repayment Ledger</h1> {{-- H1 --}}
        <p class="text-sm text-[#5C6460]">Flat agreed interest, progress bars, and transactional repayments.</p> {{-- Subtitle --}}
    </div> {{-- End heading --}}
</div> {{-- End header --}}

{{-- New Debt Entry Card --}}
<div class="bg-white border border-[#E5E1D8] rounded-[14px] p-5 mb-6"> {{-- Form card --}}
    <h2 class="font-semibold text-base text-[#141917] mb-4">Record New Debt</h2> {{-- Card title --}}

    <form method="POST" action="{{ route('debts.store') }}" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4"> {{-- Form grid --}}
        @csrf {{-- CSRF token --}}

        <div> {{-- Person dropdown --}}
            <label class="block text-xs font-medium text-[#5C6460] mb-1">Person</label> {{-- Label --}}
            <select name="person_id" required class="w-full px-3 py-2 rounded-lg border border-[#E5E1D8] text-sm bg-white"> {{-- Select --}}
                <option value="">Choose contact...</option> {{-- Placeholder --}}
                @foreach ($people as $person) {{-- User-owned contacts only --}}
                    <option value="{{ $person->id }}" @selected(old('person_id') == $person->id)>{{ $person->name }}</option> {{-- Option --}}
                @endforeach {{-- End loop --}}
            </select> {{-- End select --}}
        </div> {{-- End person --}}

        <div> {{-- Direction --}}
            <label class="block text-xs font-medium text-[#5C6460] mb-1">Direction</label> {{-- Label --}}
            <select name="direction" required class="w-full px-3 py-2 rounded-lg border border-[#E5E1D8] text-sm bg-white"> {{-- Select --}}
                <option value="lent" @selected(old('direction') === 'lent')>I Lent Money (Owed to me)</option> {{-- Lent --}}
                <option value="borrowed" @selected(old('direction') === 'borrowed')>I Borrowed Money (I owe)</option> {{-- Borrowed --}}
            </select> {{-- End select --}}
        </div> {{-- End direction --}}

        <div> {{-- Principal --}}
            <label class="block text-xs font-medium text-[#5C6460] mb-1">Principal Amount</label> {{-- Label --}}
            <input type="number" step="0.01" min="0.01" name="principal_amount" value="{{ old('principal_amount') }}" required
                   class="w-full px-3 py-2 rounded-lg border border-[#E5E1D8] text-sm font-mono tabular-nums"> {{-- Input --}}
        </div> {{-- End principal --}}

        <div> {{-- Currency --}}
            <label class="block text-xs font-medium text-[#5C6460] mb-1">Currency</label> {{-- Label --}}
            <select name="currency" required class="w-full px-3 py-2 rounded-lg border border-[#E5E1D8] text-sm bg-white"> {{-- Select --}}
                <option value="USD" @selected(old('currency') === 'USD')>USD ($)</option> {{-- USD --}}
                <option value="KHR" @selected(old('currency') === 'KHR')>KHR (៛)</option> {{-- KHR --}}
            </select> {{-- End select --}}
        </div> {{-- End currency --}}

        <div> {{-- Flat interest % --}}
            <label class="block text-xs font-medium text-[#5C6460] mb-1">Flat Interest (%)</label> {{-- Label --}}
            <input type="number" step="0.01" min="0" max="100" name="interest_rate" value="{{ old('interest_rate', 0) }}"
                   class="w-full px-3 py-2 rounded-lg border border-[#E5E1D8] text-sm font-mono tabular-nums"> {{-- Input --}}
        </div> {{-- End interest rate --}}

        <div> {{-- Optional flat interest amount override --}}
            <label class="block text-xs font-medium text-[#5C6460] mb-1">Or Flat Interest Amount</label> {{-- Label --}}
            <input type="number" step="0.01" min="0" name="flat_interest_amount" value="{{ old('flat_interest_amount') }}" placeholder="Optional"
                   class="w-full px-3 py-2 rounded-lg border border-[#E5E1D8] text-sm font-mono tabular-nums"> {{-- Input --}}
        </div> {{-- End flat override --}}

        <div> {{-- Due date --}}
            <label class="block text-xs font-medium text-[#5C6460] mb-1">Due Date</label> {{-- Label --}}
            <input type="date" name="due_date" value="{{ old('due_date') }}"
                   class="w-full px-3 py-2 rounded-lg border border-[#E5E1D8] text-sm font-mono"> {{-- Date input --}}
        </div> {{-- End due date --}}

        <div> {{-- Notes --}}
            <label class="block text-xs font-medium text-[#5C6460] mb-1">Reason / Note</label> {{-- Label --}}
            <input type="text" name="notes" value="{{ old('notes') }}" placeholder="Lab kit, tuition..."
                   class="w-full px-3 py-2 rounded-lg border border-[#E5E1D8] text-sm"> {{-- Note input --}}
        </div> {{-- End notes --}}

        <div class="sm:col-span-2 lg:col-span-4 flex justify-end"> {{-- Submit row --}}
            <button type="submit" class="bg-[#14453D] text-white px-5 py-2 rounded-lg text-sm font-medium hover:bg-[#0f352f] transition"> {{-- CTA --}}
                + Record Entry
            </button> {{-- End button --}}
        </div> {{-- End submit row --}}
    </form> {{-- End form --}}
</div> {{-- End form card --}}

{{-- Ledger Table --}}
<div class="bg-white border border-[#E5E1D8] rounded-[14px] overflow-hidden"> {{-- Table card --}}
    <div class="overflow-x-auto"> {{-- Horizontal scroll for small screens --}}
        <table class="w-full text-left border-collapse text-sm"> {{-- Ledger table --}}
            <thead class="bg-[#FAF9F6] border-b border-[#E5E1D8] text-[11px] uppercase tracking-wider text-[#5C6460]"> {{-- Table header --}}
                <tr> {{-- Column headers --}}
                    <th class="py-3 px-4">Person &amp; Note</th> {{-- Contact --}}
                    <th class="py-3 px-4">Direction</th> {{-- Lent/Borrowed --}}
                    <th class="py-3 px-4">Principal &amp; Interest</th> {{-- Breakdown --}}
                    <th class="py-3 px-4">Remaining</th> {{-- Balance --}}
                    <th class="py-3 px-4">Status</th> {{-- Lifecycle --}}
                    <th class="py-3 px-4">Log Repayment</th> {{-- Inline action --}}
                </tr> {{-- End row --}}
            </thead> {{-- End thead --}}
            <tbody class="divide-y divide-[#E5E1D8]"> {{-- Rows --}}
                @forelse ($debts as $debt) {{-- Loop debts --}}
                    @php // Status pill styling
                        $statusStyle = match ($debt->status) { // Map status to soft ledger tint
                            'settled' => 'bg-[#F3F4F6] text-[#4B5563]', // Settled
                            'partial' => 'bg-[#FEF3C7] text-[#B45309]', // Partial
                            default => 'bg-[#CCFBF1] text-[#0F766E]', // Unpaid/active
                        }; // End match
                    @endphp {{-- End PHP --}}
                    <tr class="hover:bg-[#FAF9F6]/60 align-top"> {{-- Row --}}
                        <td class="py-3.5 px-4"> {{-- Person & note --}}
                            <div class="font-semibold text-[#141917]">{{ $debt->person->name }}</div> {{-- Contact name --}}
                            <div class="text-xs text-[#5C6460]">{{ $debt->notes ?: 'No note' }}</div> {{-- Reason --}}
                            @if ($debt->due_date) {{-- Due date if set --}}
                                <div class="text-[11px] font-mono text-[#5C6460] mt-0.5">Due {{ $debt->due_date->format('Y-m-d') }}</div> {{-- Date --}}
                            @endif {{-- End due date --}}
                        </td> {{-- End cell --}}

                        <td class="py-3.5 px-4"> {{-- Direction badge --}}
                            @if ($debt->direction === 'lent')
                                <span class="px-2.5 py-0.5 rounded-full text-xs font-medium bg-[#CCFBF1] text-[#0F766E]">Lent</span> {{-- Owed to me --}}
                            @else
                                <span class="px-2.5 py-0.5 rounded-full text-xs font-medium bg-[#FEF3C7] text-[#B45309]">Borrowed</span> {{-- I owe --}}
                            @endif
                        </td> {{-- End cell --}}

                        <td class="py-3.5 px-4 font-mono tabular-nums text-xs"> {{-- Principal + interest --}}
                            <div>Principal: {{ \App\Services\CurrencyFormatter::format($debt->principal_amount, $debt->currency) }}</div> {{-- Base --}}
                            <div class="text-[#5C6460]">Interest ({{ $debt->interest_rate }}%): {{ \App\Services\CurrencyFormatter::format($debt->interest_amount, $debt->currency) }}</div> {{-- Interest --}}
                            <div class="font-semibold text-[#141917]">Total: {{ \App\Services\CurrencyFormatter::format($debt->total_amount, $debt->currency) }}</div> {{-- Total --}}
                        </td> {{-- End cell --}}

                        <td class="py-3.5 px-4 font-mono tabular-nums font-semibold text-[#141917]"> {{-- Remaining --}}
                            {{ \App\Services\CurrencyFormatter::format($debt->remaining_amount, $debt->currency) }} {{-- Remaining balance --}}
                        </td> {{-- End cell --}}

                        <td class="py-3.5 px-4"> {{-- Status --}}
                            <span class="px-2.5 py-0.5 rounded-full text-xs font-medium {{ $statusStyle }}">{{ ucfirst($debt->status) }}</span> {{-- Status badge --}}
                        </td> {{-- End cell --}}

                        <td class="py-3.5 px-4"> {{-- Inline repayment form --}}
                            @if ($debt->status !== 'settled') {{-- Hide form once settled --}}
                                <form method="POST" action="{{ route('repayments.store', $debt) }}" class="flex flex-wrap items-center gap-1.5"> {{-- Repayment POST --}}
                                    @csrf {{-- CSRF --}}
                                    <input type="number" step="0.01" min="0.01" name="amount" placeholder="Amt" required
                                           class="w-24 px-2 py-1 rounded border border-[#E5E1D8] text-xs font-mono tabular-nums"> {{-- Amount --}}
                                    <input type="date" name="paid_at" value="{{ now()->toDateString() }}" required
                                           class="px-2 py-1 rounded border border-[#E5E1D8] text-xs font-mono"> {{-- Date --}}
                                    <button type="submit" class="px-2.5 py-1 rounded bg-[#14453D] text-white text-xs font-medium hover:bg-[#0f352f]"> {{-- Submit --}}
                                        + Repay
                                    </button> {{-- End button --}}
                                </form> {{-- End form --}}
                            @else
                                <span class="text-xs text-[#5C6460]">Settled</span> {{-- Settled label --}}
                            @endif {{-- End conditional --}}
                        </td> {{-- End cell --}}
                    </tr> {{-- End row --}}
                @empty {{-- Empty state --}}
                    <tr> {{-- Single span row --}}
                        <td colspan="6" class="py-8 px-4 text-center text-[#5C6460]">No debt records yet.</td> {{-- Message --}}
                    </tr> {{-- End row --}}
                @endforelse {{-- End loop --}}
            </tbody> {{-- End tbody --}}
        </table> {{-- End table --}}
    </div> {{-- End scroll --}}
</div> {{-- End table card --}}
@endsection {{-- End content --}}