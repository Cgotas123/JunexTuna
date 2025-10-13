<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\TaxTable;
use Illuminate\Http\Request;

class TaxTableController extends Controller
{
    public function index()
    {
        $currentYear = now()->year;
        $years = TaxTable::distinct()->pluck('year')->sortDesc();
        $selectedYear = request('year', $currentYear);
        
        $taxBrackets = TaxTable::forYear($selectedYear)
            ->orderBy('bracket_min')
            ->paginate(15);

        return view('admin.tax-tables.index', compact('taxBrackets', 'years', 'selectedYear'));
    }

    public function create()
    {
        $years = range(now()->year - 2, now()->year + 2);
        return view('admin.tax-tables.create', compact('years'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'year' => 'required|integer|min:2020|max:2030',
            'bracket_min' => 'required|numeric|min:0',
            'bracket_max' => 'nullable|numeric|min:0',
            'tax_rate' => 'required|numeric|min:0|max:1',
            'base_tax' => 'required|numeric|min:0',
            'excess_rate' => 'required|numeric|min:0|max:1',
            'description' => 'nullable|string|max:255',
            'is_active' => 'boolean'
        ]);

        TaxTable::create($request->all());

        return redirect()->route('admin.tax-tables.index')
            ->with('success', 'Tax bracket created successfully.');
    }

    public function edit(TaxTable $taxTable)
    {
        $years = range(now()->year - 2, now()->year + 2);
        return view('admin.tax-tables.edit', compact('taxTable', 'years'));
    }

    public function update(Request $request, TaxTable $taxTable)
    {
        $request->validate([
            'year' => 'required|integer|min:2020|max:2030',
            'bracket_min' => 'required|numeric|min:0',
            'bracket_max' => 'nullable|numeric|min:0',
            'tax_rate' => 'required|numeric|min:0|max:1',
            'base_tax' => 'required|numeric|min:0',
            'excess_rate' => 'required|numeric|min:0|max:1',
            'description' => 'nullable|string|max:255',
            'is_active' => 'boolean'
        ]);

        $taxTable->update($request->all());

        return redirect()->route('admin.tax-tables.index')
            ->with('success', 'Tax bracket updated successfully.');
    }

    public function destroy(TaxTable $taxTable)
    {
        $taxTable->delete();

        return redirect()->route('admin.tax-tables.index')
            ->with('success', 'Tax bracket deleted successfully.');
    }

    public function copyYear(Request $request)
    {
        $request->validate([
            'from_year' => 'required|integer',
            'to_year' => 'required|integer|different:from_year'
        ]);

        $fromBrackets = TaxTable::forYear($request->from_year)->get();
        
        if ($fromBrackets->isEmpty()) {
            return redirect()->back()->with('error', 'No tax brackets found for the selected year.');
        }

        // Delete existing brackets for target year
        TaxTable::where('year', $request->to_year)->delete();

        // Copy brackets to new year
        foreach ($fromBrackets as $bracket) {
            TaxTable::create([
                'year' => $request->to_year,
                'bracket_min' => $bracket->bracket_min,
                'bracket_max' => $bracket->bracket_max,
                'tax_rate' => $bracket->tax_rate,
                'base_tax' => $bracket->base_tax,
                'excess_rate' => $bracket->excess_rate,
                'description' => $bracket->description,
                'is_active' => $bracket->is_active
            ]);
        }

        return redirect()->route('admin.tax-tables.index', ['year' => $request->to_year])
            ->with('success', "Tax brackets copied from {$request->from_year} to {$request->to_year} successfully.");
    }
}
