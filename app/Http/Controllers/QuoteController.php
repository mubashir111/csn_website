<?php

namespace App\Http\Controllers;

use App\Models\Quote;
use Illuminate\Http\Request;

class QuoteController extends Controller
{
    public function store(Request $request)
    {
        $validated = $request->validate([
            'company_name' => 'required|string|max:255',
            'name' => 'required|string|max:255',
            'phone' => 'required|string|max:50',
            'email' => 'required|email|max:255',
            'mode' => 'nullable|string|max:50',
            'origin' => 'required|string|max:255',
            'destination' => 'required|string|max:255',
            'cargo_type' => 'required|string|max:255',
            'cargo_ready_by' => 'required|date',
            'pieces' => 'required|integer',
            'weight' => 'required|numeric',
            'dangerous_goods' => 'nullable', // Checkboxes send 'on' if checked, null if not
            'cargo_aircraft_only' => 'nullable',
            'screened_cargo' => 'nullable',
        ]);

        // Convert checkbox "on" to boolean
        $validated['dangerous_goods'] = $request->has('dangerous_goods');
        $validated['cargo_aircraft_only'] = $request->has('cargo_aircraft_only');
        $validated['screened_cargo'] = $request->has('screened_cargo');

        Quote::create($validated);

        return redirect()->back()->with('success', true);
    }
}
