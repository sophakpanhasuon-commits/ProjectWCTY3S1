<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\View\RedirectResponse;
use App\Services\PersonNettingService;
use App\Models\Person;


class PersonController extends Controller
{
    //
    public function index(PersonNettingService $netting): View
    {
        $people = Person::query()
            ->where('user_id', auth()->id())
            ->withCount(['debts as open_debts_count' => fn ($q) => $q->where('status','!=','settled')])
            ->orderBy('name')
            ->get()
            ->map(function(Person $person) use ($netting) {
                $person->net_by_currency = $netting->netByCurrency($person);
                return $person;
            });
        return view('people.index', compact('people'));
    }
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required','string','max:255'],
            'phone_or_telegram' => ['nullable', 'string', 'max:100'],
            'notes' => ['nullable','string','max:1000'],
        ]);

        Person::create([
            ...$validated,
            'user_id' => auth()->id(),
        ]);

        return back()->with('success', 'Contact added.');
    }
}
