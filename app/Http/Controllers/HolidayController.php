<?php

namespace App\Http\Controllers;

use App\Models\Holiday;
use Illuminate\Http\Request;
use Carbon\Carbon;

class HolidayController extends Controller
{
    public function index()
    {
        $holidays = Holiday::orderBy('date')->get();
        $upcomingHolidays = Holiday::upcoming()->take(5)->get();
        
        return view('holidays.index', compact('holidays', 'upcomingHolidays'));
    }

    public function create()
    {
        return view('holidays.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'date' => 'required|date',
            'type' => 'required|in:regular,special_non_working,national',
            'description' => 'nullable|string',
            'is_recurring' => 'boolean',
        ]);

        Holiday::create([
            'name' => $request->name,
            'date' => $request->date,
            'type' => $request->type,
            'description' => $request->description,
            'is_recurring' => $request->has('is_recurring'),
        ]);

        return redirect()->route('holidays.index')->with('success', 'Holiday added successfully.');
    }

    public function show(Holiday $holiday)
    {
        return view('holidays.show', compact('holiday'));
    }

    public function edit(Holiday $holiday)
    {
        return view('holidays.edit', compact('holiday'));
    }

    public function update(Request $request, Holiday $holiday)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'date' => 'required|date',
            'type' => 'required|in:regular,special_non_working,national',
            'description' => 'nullable|string',
            'is_recurring' => 'boolean',
        ]);

        $holiday->update([
            'name' => $request->name,
            'date' => $request->date,
            'type' => $request->type,
            'description' => $request->description,
            'is_recurring' => $request->has('is_recurring'),
        ]);

        return redirect()->route('holidays.index')->with('success', 'Holiday updated successfully.');
    }

    public function destroy(Holiday $holiday)
    {
        $holiday->delete();
        return redirect()->route('holidays.index')->with('success', 'Holiday deleted successfully.');
    }

    // API endpoint to get holidays for a specific year
    public function getHolidaysByYear($year)
    {
        $holidays = Holiday::whereYear('date', $year)->get();
        return response()->json($holidays);
    }

    // Check if a specific date is a holiday
    public function checkDate(Request $request)
    {
        $request->validate([
            'date' => 'required|date',
        ]);

        $holiday = Holiday::where('date', $request->date)->first();
        
        return response()->json([
            'is_holiday' => !is_null($holiday),
            'holiday' => $holiday
        ]);
    }
}