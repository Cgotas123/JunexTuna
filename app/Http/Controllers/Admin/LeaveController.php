<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Leave;
use Illuminate\Http\Request;

class LeaveController extends Controller
{
    public function index()
    {
        $leaves = Leave::with(['employee'])
            ->latest()
            ->paginate(20);

        $stats = [
            'total' => Leave::count(),
            'pending' => Leave::where('status', 'pending')->count(),
            'approved' => Leave::where('status', 'approved')->count(),
            'rejected' => Leave::where('status', 'rejected')->count(),
        ];

        return view('admin.leaves.index', compact('leaves', 'stats'));
    }

    public function approve(Request $request, $id)
    {
        $leave = Leave::findOrFail($id);
        
        if ($leave->status !== 'pending') {
            return redirect()->back()->with('error', 'This leave request has already been processed.');
        }

        $leave->update([
            'status' => 'approved',
            'processed_at' => now(),
            'processed_by' => auth()->user()->name,
        ]);

        return redirect()->back()->with('success', 'Leave request approved successfully!');
    }

    public function reject(Request $request, $id)
    {
        $leave = Leave::findOrFail($id);
        
        if ($leave->status !== 'pending') {
            return redirect()->back()->with('error', 'This leave request has already been processed.');
        }

        $leave->update([
            'status' => 'rejected',
            'processed_at' => now(),
            'processed_by' => auth()->user()->name,
        ]);

        return redirect()->back()->with('success', 'Leave request rejected.');
    }
}
