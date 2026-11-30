<?php

namespace App\Http\Controllers;

use App\Models\Task;
use App\Models\User;
use Illuminate\Http\Request;

class TaskController extends Controller
{
    // Admin: Create a task
    public function store(Request $request)
    {
        $validated = $request->validate([
            'assigned_to' => 'required|exists:users,id',
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'due_date' => 'nullable|date',
        ]);

        $employee = User::findOrFail($validated['assigned_to']);

        if ($employee->role !== 'employee') {
            return response()->json([
                'message' => 'Selected user is not an employee.'
            ], 422);
        }

        $task = Task::create([
            'assigned_to' => $employee->id,
            'assigned_by' => $request->user()->id,
            'title' => $validated['title'],
            'description' => $validated['description'] ?? null,
            'due_date' => $validated['due_date'] ?? null,
            'status' => 'pending',
        ]);

        return response()->json([
            'message' => 'Task assigned successfully',
            'task' => $task
        ], 201);
    }

    // Employee: View own tasks
    public function myTasks(Request $request)
    {
        $tasks = Task::where('assigned_to', $request->user()->id)
            ->latest()
            ->get();

        return response()->json([
            'tasks' => $tasks
        ]);
    }

    // Employee: Update task status
    public function updateStatus(Request $request, $id)
    {
        $validated = $request->validate([
            'status' => 'required|in:pending,in_progress,completed'
        ]);

        $task = Task::where('assigned_to', $request->user()->id)
            ->findOrFail($id);

        $task->update([
            'status' => $validated['status']
        ]);

        return response()->json([
            'message' => 'Task status updated successfully',
            'task' => $task
        ]);
    }

    // Admin: View all tasks
    public function index()
    {
        $tasks = Task::with(['assignedTo', 'assignedBy'])
            ->latest()
            ->get();

        return response()->json([
            'tasks' => $tasks
        ]);
    }
}
