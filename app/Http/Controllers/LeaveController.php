<?php

namespace App\Http\Controllers;

use App\Jobs\SendLeaveEmail;
use App\Models\Leave;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

class LeaveController extends Controller
{
    // List all leaves
    public function index()
    {
        $leaves = Leave::with('employee')->get();

        return response()->json([
            'status' => true,
            'data' => $leaves
        ]);
    }

    // Apply a leave
    public function store(Request $request)
    {
        $request->validate([
        'employee_id' => 'required|exists:employees,id',
        // 1. Add validation for type
        'type'        => 'required|string', 
        'start_date'  => 'required|date',
        'end_date'    => 'required|date|after_or_equal:start_date',
        'reason'      => 'required|string',
        // 'status' is removed from validation because users shouldn't set their own status to 'approved'
        ]);

        $leave = Leave::create([
            'employee_id' => $request->employee_id,
            'type' => $request->type,
            'start_date' => $request->start_date,
            'end_date' => $request->end_date,
            'reason' => $request->reason,
            'status' => 'pending' //forcing default status to pending
        ]);

        SendLeaveEmail::dispatch($leave);

        return response()->json([
            'status' => true,
            'message' => 'Leave applied successfully',
            'data' => $leave
        ], 201);
    }

    // Show specific leave
    public function show($id)
    {
        $leave = Leave::with('employee')->find($id);

        if (!$leave) {
            return response()->json(['status' => false, 'message' => 'Leave not found'], 404);
        }

        return response()->json([
            'status' => true,
            'data' => $leave
        ]);
    }

    // Update leave
    public function update(Request $request, $id)
    {
        $leave = Leave::find($id);

        if (!$leave) {
            return response()->json(['status' => false, 'message' => 'Leave not found'], 404);
        }

        if ($request->has('status')) {
            Gate::authorize('approve', $leave);
        }

        if($request->has('reason') || $request->has('start_date') || $request->has('end_date')) {
            Gate::authorize('update', $leave);
        }

        $request->validate([
            'start_date' => 'sometimes|date',
            'end_date' => 'sometimes|date|after_or_equal:start_date',
            'reason' => 'sometimes|string',
            'status' => 'sometimes|in:pending,approved,rejected'
        ]);

        $leave->update($request->only('start_date','end_date','reason','status'));

        return response()->json([
            'status' => true,
            'message' => 'Leave updated successfully',
            'data' => $leave
        ]);
    }

    // Delete leave
    public function destroy($id)
    {
        $leave = Leave::find($id);

        if (!$leave) {
            return response()->json(['status' => false, 'message' => 'Leave not found'], 404);
        }

        $leave->delete();

        return response()->json([
            'status' => true,
            'message' => 'Leave deleted successfully'
        ]);
    }
}
