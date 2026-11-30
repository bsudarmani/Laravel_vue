<?php

namespace App\Http\Controllers;

use App\Models\Attendance;
use Illuminate\Http\Request;

class AttendanceController extends Controller
{
    // EMPLOYEE: CHECK IN
    public function checkIn(Request $request)
    {
        $today = now()->toDateString();

        $existing = Attendance::where('user_id', $request->user()->id)
            ->whereDate('attendance_date', $today)
            ->first();

        if ($existing) {
            return response()->json([
                'message' => 'You have already checked in today.'
            ], 409);
        }

        $attendance = Attendance::create([
            'user_id' => $request->user()->id,
            'attendance_date' => $today,
            'check_in' => now(),
            'status' => 'present',
        ]);

        return response()->json([
            'message' => 'Check-in successful!',
            'attendance' => $attendance,
        ], 201);
    }

    // EMPLOYEE: CHECK OUT
    public function checkOut(Request $request)
    {
        $today = now()->toDateString();

        $attendance = Attendance::where(
            'user_id',
            $request->user()->id
        )
        ->whereDate('attendance_date', $today)
        ->first();

        if (!$attendance) {
            return response()->json([
                'message' => 'Please check in first.'
            ], 404);
        }

        if ($attendance->check_out) {
            return response()->json([
                'message' => 'You have already checked out.'
            ], 409);
        }

        $attendance->update([
            'check_out' => now(),
        ]);

        return response()->json([
            'message' => 'Check-out successful!',
            'attendance' => $attendance,
        ]);
    }

    // EMPLOYEE: VIEW MY ATTENDANCE
    public function myAttendance(Request $request)
    {
        $records = Attendance::where(
            'user_id',
            $request->user()->id
        )
        ->latest('attendance_date')
        ->get();

        return response()->json([
            'attendance' => $records,
        ]);
    }

    // ADMIN: VIEW ALL ATTENDANCE
    public function index()
    {
        return response()->json([
            'attendance' => Attendance::with('user')
                ->latest('attendance_date')
                ->get()
        ]);
    }
}
