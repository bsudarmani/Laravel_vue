<?php

namespace App\Http\Controllers;

use App\Models\Employee;
use App\Models\User;
use Illuminate\Http\Request;

class EmployeeController extends Controller
{
    // ADMIN: VIEW ALL EMPLOYEES
    public function index()
    {
        $employees = Employee::with('user')->latest()->get();

        return response()->json([
            'employees' => $employees
        ]);
    }

    //Admin:get registered employees without profiles
    public function availableUsers()
    {
        $users=User::where('role','employee')
        ->whereDoesntHave('employee')
        ->select('id','name','email')
        ->get();
        return response()->json([
            'users'=>$users
        ]);
    }

   // Admin: Create employee profile
public function store(Request $request)
{
    $validated = $request->validate([
        'user_id' => 'required|exists:users,id',
        'department' => 'required|string|max:255',
        'designation' => 'required|string|max:255',
        'phone' => 'nullable|string|max:20',
        'salary' => 'required|numeric|min:0',
        'joining_date' => 'nullable|date',
    ]);

    $user = User::findOrFail($validated['user_id']);

    if ($user->role !== 'employee') {
        return response()->json([
            'message' => 'Selected user is not an employee.'
        ], 422);
    }

    if ($user->employee()->exists()) {
        return response()->json([
            'message' => 'Employee profile already exists.'
        ], 422);
    }

    $employee = Employee::create($validated);

    return response()->json([
        'message' => 'Employee profile created successfully.',
        'employee' => $employee->load('user')
    ], 201);
}

    // ADMIN: VIEW SINGLE EMPLOYEE
    public function show(string $id)
    {
        $employee = Employee::with('user')->findOrFail($id);

        return response()->json([
            'employee' => $employee
        ]);
    }

    // ADMIN: UPDATE EMPLOYEE
    public function update(Request $request, string $id)
    {
        $employee = Employee::findOrFail($id);

        $validated = $request->validate([
            'department' => ['sometimes', 'required', 'string'],
            'designation' => ['sometimes', 'required', 'string'],
            'phone' => ['nullable', 'string', 'max:20'],
            'salary' => ['sometimes', 'required', 'numeric', 'min:0'],
            'joining_date' => ['nullable', 'date'],
            'status' => ['sometimes', 'required', 'in:active,inactive'],
        ]);

        $employee->update($validated);

        return response()->json([
            'message' => 'Employee updated successfully!',
            'employee' => $employee->load('user')
        ]);
    }

    // ADMIN: DELETE EMPLOYEE
    public function destroy(string $id)
    {
        $employee = Employee::findOrFail($id);

        $employee->delete();

        return response()->json([
            'message' => 'Employee deleted successfully!'
        ]);
    }

  // Employee: View own profile
public function myProfile(Request $request)
{
    $employee = Employee::with('user')
        ->where('user_id', $request->user()->id)
        ->first();

    if (!$employee) {
        return response()->json([
            'message' => 'Employee profile not found. Contact admin.'
        ], 404);
    }

    return response()->json([
        'employee' => $employee
    ]);
}
}
