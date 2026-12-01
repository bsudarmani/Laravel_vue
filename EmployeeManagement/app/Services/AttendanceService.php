<?php

namespace App\Services;

use App\Models\Attendance;

class AttendanceService
{

    public function checkIn($userId)
    {
        $today = now()->toDateString();


        $existingAttendance = Attendance::where('user_id', $userId)
            ->whereDate('attendance_date', $today)
            ->first();

        if ($existingAttendance) {
            abort(409, 'You have already checked in today.');
        }


        return Attendance::create([
            'user_id' => $userId,
            'attendance_date' => $today,
            'check_in' => now(),
            'status' => 'present',
        ]);
    }

    public function checkOut($userId)
    {
        $today = now()->toDateString();


        $attendance = Attendance::where('user_id', $userId)
            ->whereDate('attendance_date', $today)
            ->first();

        if (!$attendance) {
            abort(404, 'Please check in first.');
        }


        if ($attendance->check_out !== null) {
            abort(409, 'You have already checked out today.');
        }

        $attendance->update([
            'check_out' => now(),
        ]);

        return $attendance->fresh();
    }


    public function myAttendance($userId)
    {
        return Attendance::where('user_id', $userId)
            ->latest('attendance_date')
            ->get();
    }

    
    public function index()
    {
        return Attendance::with('user')
            ->latest('attendance_date')
            ->get();
    }
}
