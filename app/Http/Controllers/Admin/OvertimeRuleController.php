<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\OvertimeRule;
use Illuminate\Http\Request;

class OvertimeRuleController extends Controller
{
    public function index()
    {
        $rules = OvertimeRule::latest()->paginate(15);
        return view('admin.overtime-rules.index', compact('rules'));
    }

    public function create()
    {
        return view('admin.overtime-rules.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'rule_type' => 'required|string',
            'multiplier' => 'required|numeric|min:1|max:5',
            'min_hours' => 'required|numeric|min:0',
            'max_hours' => 'nullable|numeric|min:0',
            'applies_to_weekends' => 'boolean',
            'applies_to_holidays' => 'boolean',
            'is_active' => 'boolean'
        ]);

        OvertimeRule::create($request->all());

        return redirect()->route('admin.overtime-rules.index')
            ->with('success', 'Overtime rule created successfully.');
    }

    public function show(OvertimeRule $overtimeRule)
    {
        return view('admin.overtime-rules.show', compact('overtimeRule'));
    }

    public function edit(OvertimeRule $overtimeRule)
    {
        return view('admin.overtime-rules.edit', compact('overtimeRule'));
    }

    public function update(Request $request, OvertimeRule $overtimeRule)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'rule_type' => 'required|string',
            'multiplier' => 'required|numeric|min:1|max:5',
            'min_hours' => 'required|numeric|min:0',
            'max_hours' => 'nullable|numeric|min:0',
            'applies_to_weekends' => 'boolean',
            'applies_to_holidays' => 'boolean',
            'is_active' => 'boolean'
        ]);

        $overtimeRule->update($request->all());

        return redirect()->route('admin.overtime-rules.index')
            ->with('success', 'Overtime rule updated successfully.');
    }

    public function destroy(OvertimeRule $overtimeRule)
    {
        $overtimeRule->delete();

        return redirect()->route('admin.overtime-rules.index')
            ->with('success', 'Overtime rule deleted successfully.');
    }

    public function toggle(OvertimeRule $overtimeRule)
    {
        $overtimeRule->update(['is_active' => !$overtimeRule->is_active]);

        $status = $overtimeRule->is_active ? 'activated' : 'deactivated';
        return redirect()->back()->with('success', "Overtime rule {$status} successfully.");
    }
}
