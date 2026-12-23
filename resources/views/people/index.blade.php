@extends('layouts.app') {{-- Reuse the warm-stone TallyLedger shell --}}

@section('title', 'People Netting') {{-- Set browser tab title --}}

@section('content') {{-- Start main content block --}}
<div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-6"> {{-- Header row --}}
    <div> {{-- Title block --}}
        <h1 class="text-2xl font-bold tracking-tight text-[#141917]">People Netting</h1> {{-- Page heading --}}
        <p class="text-sm text-[#5C6460]">Open balances netted separately per currency—never mixed.</p> {{-- Subtitle --}}
    </div> {{-- End title block --}}
</div> {{-- End header row --}}

<div class="grid grid-cols-1 lg:grid-cols-3 gap-6"> {{-- Left: cards grid, Right: quick add contact --}}
    <div class="lg:col-span-2 grid grid-cols-1 md:grid-cols-2 gap-4"> {{-- Contact cards --}}
        @forelse ($people as $person) {{-- Loop over contacts owned by auth user --}}
            <div class="bg-white border border-[#E5E1D8] rounded-[14px] p-5 flex flex-col justify-between gap-4"> {{-- Paper card --}}
                <div> {{-- Top identity section --}}
                    <div class="flex items-start justify-between gap-2"> {{-- Name + open count --}}
                        <div> {{-- Name & contact --}}
                            <h2 class="font-semibold text-base text-[#141917]">{{ $person->name }}</h2> {{-- Contact name --}}
                            @if ($person->phone_or_telegram) {{-- Show handle only when present --}}
                                <p class="text-xs text-[#5C6460] font-mono mt-0.5">{{ $person->phone_or_telegram }}</p> {{-- Phone/Telegram --}}
                            @endif {{-- End conditional --}}
                        </div> {{-- End name & contact --}}
                        <span class="text-xs px-2.5 py-0.5 rounded-full bg-[#FAF9F6] border border-[#E5E1D8] text-[#5C6460] font-mono tabular-nums"> {{-- Open badge --}}
                            {{ $person->open_debts_count }} open {{-- SQL-counted open debts --}}
                        </span> {{-- End badge --}}
                    </div> {{-- End header --}}

                    @if ($person->notes) {{-- Optional contact note --}}
                        <p class="text-xs text-[#5C6460] mt-3">{{ $person->notes }}</p> {{-- Note text --}}
                    @endif {{-- End conditional --}}
                </div> {{-- End identity section --}}

                <div class="pt-3 border-t border-[#E5E1D8] space-y-2"> {{-- Per-currency netting breakdown --}}
                    @forelse ($person->net_by_currency as $currency => $summary) {{-- Iterate USD / KHR buckets --}}
                        @php // Local display helpers for this currency bucket
                            $net = $summary['net']; // Positive = owed to you; negative = you owe
                            $pillClass = match (true) { // Choose soft semantic pill colors
                                $net > 0 => 'bg-[#CCFBF1] text-[#0F766E]', // Net owed to you
                                $net < 0 => 'bg-[#FEF3C7] text-[#B45309]', // Net you owe
                                default => 'bg-[#F3F4F6] text-[#4B5563]', // Balanced/zero
                            }; // End match
                        @endphp {{-- End PHP block --}}

                        <div class="flex items-center justify-between text-sm"> {{-- Currency row --}}
                            <span class="font-mono text-xs text-[#5C6460]">{{ $currency }}</span> {{-- Currency code --}}
                            <span class="font-mono tabular-nums text-xs px-2.5 py-0.5 rounded-full font-medium {{ $pillClass }}"> {{-- Net pill --}}
                                @if ($net > 0)
                                    Owes you {{ \App\Services\CurrencyFormatter::format($net, $currency) }} {{-- Positive net --}}
                                @elseif ($net < 0)
                                    You owe {{ \App\Services\CurrencyFormatter::format(abs($net), $currency) }} {{-- Negative net --}}
                                @else
                                    Even {{ \App\Services\CurrencyFormatter::format(0, $currency) }} {{-- Zero net --}}
                                @endif
                            </span> {{-- End net pill --}}
                        </div> {{-- End currency row --}}
                        <div class="flex justify-between text-[11px] text-[#5C6460] font-mono tabular-nums"> {{-- Raw lent vs borrowed --}}
                            <span>Lent {{ \App\Services\CurrencyFormatter::format($summary['lent'], $currency) }}</span> {{-- Lent total --}}
                            <span>Borrowed {{ \App\Services\CurrencyFormatter::format($summary['borrowed'], $currency) }}</span> {{-- Borrowed total --}}
                        </div> {{-- End raw breakdown --}}
                    @empty {{-- No open debts for this person --}}
                        <p class="text-xs text-[#5C6460]">No open balances.</p> {{-- Empty currency state --}}
                    @endforelse {{-- End currency loop --}}
                </div> {{-- End netting section --}}
            </div> {{-- End paper card --}}
        @empty {{-- No contacts yet --}}
            <div class="md:col-span-2 bg-white border border-[#E5E1D8] rounded-[14px] p-8 text-center text-sm text-[#5C6460]"> {{-- Empty state --}}
                No contacts yet. Add your first person on the right to start tracking debts. {{-- Prompt --}}
            </div> {{-- End empty state --}}
        @endforelse {{-- End contacts loop --}}
    </div> {{-- End cards grid --}}

    <div class="bg-white border border-[#E5E1D8] rounded-[14px] p-5 h-fit"> {{-- Add contact form card --}}
        <h2 class="font-semibold text-base text-[#141917] mb-4">Add Contact</h2> {{-- Form heading --}}

        <form method="POST" action="{{ route('people.store') }}" class="space-y-4"> {{-- Submit to PersonController@store --}}
            @csrf {{-- CSRF protection token --}}

            <div> {{-- Name field --}}
                <label class="block text-xs font-medium text-[#5C6460] mb-1">Name</label> {{-- Label --}}
                <input type="text" name="name" value="{{ old('name') }}" required
                       class="w-full px-3 py-2 rounded-lg border border-[#E5E1D8] text-sm focus:outline-none focus:border-[#14453D]"> {{-- Input --}}
            </div> {{-- End name field --}}

            <div> {{-- Phone/Telegram field --}}
                <label class="block text-xs font-medium text-[#5C6460] mb-1">Phone or Telegram</label> {{-- Label --}}
                <input type="text" name="phone_or_telegram" value="{{ old('phone_or_telegram') }}" placeholder="+855 12 345 678"
                       class="w-full px-3 py-2 rounded-lg border border-[#E5E1D8] text-sm focus:outline-none focus:border-[#14453D]"> {{-- Input --}}
            </div> {{-- End handle field --}}

            <div> {{-- Notes field --}}
                <label class="block text-xs font-medium text-[#5C6460] mb-1">Notes</label> {{-- Label --}}
                <textarea name="notes" rows="3"
                          class="w-full px-3 py-2 rounded-lg border border-[#E5E1D8] text-sm focus:outline-none focus:border-[#14453D]">{{ old('notes') }}</textarea> {{-- Textarea --}}
            </div> {{-- End notes field --}}

            <button type="submit" class="w-full bg-[#14453D] text-white py-2 rounded-lg text-sm font-medium hover:bg-[#0f352f] transition"> {{-- Submit CTA --}}
                Save Contact
            </button> {{-- End button --}}
        </form> {{-- End form --}}
    </div> {{-- End form card --}}
</div> {{-- End main grid --}}
@endsection {{-- End content block --}}