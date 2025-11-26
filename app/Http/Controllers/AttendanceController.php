<?php

namespace App\Http\Controllers;

use App\Models\Attendance;
use App\Models\Employee;
use Illuminate\Http\Request;

class AttendanceController extends Controller
{
    // List all attendances
    public function index()
    {
        $attendances = Attendance::with('employee')->get();

        return response()->json([
            'status' => true,
            'data' => $attendances
        ]);
    }

    //employe check in
    public function checkIn(Request $request)
    {
        $employee = $request->user();
        $today = Carbon::today();

        // Check if already checked in today
        $existing = Attendance::where('employee_id', $employee->id)
            ->where('date', $today)
            ->first();

        if ($existing) {
            return response()->json([
                'status' => false,
                'message' => 'You have already checked in today.'
            ], 400);
        }

        $attendance = Attendance::create([
            'employee_id' => $employee->id,
            'date' => $today,
            'status' => 'present',
            'check_in' => Carbon::now(),
        ]);

        return response()->json([
            'status' => true,
            'message' => 'Checked in successfully',
            'attendance' => $attendance
        ]);
    }  


    // employ check out
    public function checkOut(Request $request)
    {
        $employee = $request->user();
        $today = Carbon::today();

        // Find today's attendance
        $attendance = Attendance::where('employee_id', $employee->id)
            ->where('date', $today)
            ->first();

        if (!$attendance) {
            return response()->json([
                'status' => false,
                'message' => 'You need to check in first.'
            ], 400);
        }

        if ($attendance->check_out) {
            return response()->json([
                'status' => false,
                'message' => 'You have already checked out today.'
            ], 400);
        }

        $attendance->update([
            'check_out' => Carbon::now()
        ]);

        return response()->json([
            'status' => true,
            'message' => 'Checked out successfully',
            'attendance' => $attendance
        ]);
    }


    // Create a new attendance
    public function store(Request $request)
    {
        $request->validate([
            'employee_id' => 'required|exists:employees,id',
            'date' => 'required|date',
            'status' => 'required|in:present,absent,leave'
        ]);

        $attendance = Attendance::create([
            'employee_id' => $request->employee_id,
            'date' => $request->date,
            'status' => $request->status
        ]);

        return response()->json([
            'status' => true,
            'message' => 'Attendance recorded successfully',
            'data' => $attendance
        ], 201);
    }

    // Show specific attendance
    public function show($id)
    {
        $attendance = Attendance::with('employee')->find($id);

        if (!$attendance) {
            return response()->json(['status' => false, 'message' => 'Attendance not found'], 404);
        }

        return response()->json([
            'status' => true,
            'data' => $attendance
        ]);
    }

    // Update attendance
    public function update(Request $request, $id)
    {
        $attendance = Attendance::find($id);

        if (!$attendance) {
            return response()->json(['status' => false, 'message' => 'Attendance not found'], 404);
        }

        $request->validate([
            'date' => 'sometimes|date',
            'status' => 'sometimes|in:present,absent,leave'
        ]);

        $attendance->update($request->only('date', 'status'));

        return response()->json([
            'status' => true,
            'message' => 'Attendance updated successfully',
            'data' => $attendance
        ]);
    }

    // Delete attendance
    public function destroy($id)
    {
        $attendance = Attendance::find($id);

        if (!$attendance) {
            return response()->json(['status' => false, 'message' => 'Attendance not found'], 404);
        }

        $attendance->delete();

        return response()->json([
            'status' => true,
            'message' => 'Attendance deleted successfully'
        ]);
    }
}
