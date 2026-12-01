<?php

namespace App\Http\Controllers;

use App\Services\AttendanceService;
use Illuminate\Http\Request;

class AttendanceController extends Controller
{
    protected $attendanceService;

    public function __construct(AttendanceService $attendanceService)
    {
        $this->attendanceService = $attendanceService;
    }


    public function checkIn(Request $request)
    {
        $attendance = $this->attendanceService->checkIn(
            $request->user()->id
        );

        return response()->json([
            'message' => 'Check-in successful',
            'attendance' => $attendance
        ], 201);
    }


    public function checkOut(Request $request)
    {
        $attendance = $this->attendanceService->checkOut(
            $request->user()->id
        );

        return response()->json([
            'message' => 'Check-out successful',
            'attendance' => $attendance
        ]);
    }


    public function myAttendance(Request $request)
    {
        $attendance = $this->attendanceService->myAttendance(
            $request->user()->id
        );

        return response()->json([
            'attendance' => $attendance
        ]);
    }

    public function index()
    {
        $attendance = $this->attendanceService->index();

        return response()->json([
            'attendance' => $attendance
        ]);
    }
}
