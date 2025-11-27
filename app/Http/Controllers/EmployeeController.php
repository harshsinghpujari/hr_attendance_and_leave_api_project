<?php

namespace App\Http\Controllers;

use App\Models\Employee;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class EmployeeController extends Controller
{
    // Get all employees
    public function index()
    {
        $employees = Employee::all();
        return response()->json([
            'status' => true,
            'data' => $employees
        ]);
    }
    
    // Create new employee
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string',
            'email' => 'required|email|unique:employees,email',
            'password' => 'required|min:6',
            'role' => 'nullable|string'
        ]);

        $employee = Employee::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => $request->role ?? 'employee'
        ]);

        return response()->json([
            'status' => true,
            'message' => 'Employee created successfully',
            'employee' => $employee
        ], 201);
    }

    // Get single employee by ID
    public function show($id)
    {
        $employee = Employee::find($id);
        if (!$employee) {
            return response()->json([
                'status' => false,
                'message' => 'Employee not found'
            ], 404);
        }

        return response()->json([
            'status' => true,
            'employee' => $employee
        ]);
    }

    // Update employee by ID
    public function update(Request $request, $id)
    {
        $employee = Employee::find($id);
        if (!$employee) {
            return response()->json([
                'status' => false,
                'message' => 'Employee not found'
            ], 404);
        }

        $request->validate([
            'name' => 'sometimes|string',
            'email' => 'sometimes|email|unique:employees,email,' . $id,
            'password' => 'sometimes|min:6',
            'role' => 'sometimes|string'
        ]);

        if ($request->has('name')) $employee->name = $request->name;
        if ($request->has('email')) $employee->email = $request->email;
        if ($request->has('password')) $employee->password = Hash::make($request->password);
        if ($request->has('role')) $employee->role = $request->role;

        $employee->save();

        return response()->json([
            'status' => true,
            'message' => 'Employee updated successfully',
            'employee' => $employee
        ]);
    }

    // Delete employee by ID
    public function destroy($id)
    {
        $employee = Employee::find($id);
        if (!$employee) {
            return response()->json([
                'status' => false,
                'message' => 'Employee not found'
            ], 404);
        }

        $employee->delete();

        return response()->json([
            'status' => true,
            'message' => 'Employee deleted successfully'
        ]);
    }
}
