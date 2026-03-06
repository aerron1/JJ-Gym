<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Attendance;
use App\Models\Member;
use App\Models\Trainer;
use Carbon\Carbon;

class AttendanceController extends Controller
{
    // ✅ Show Attendance Page
    public function index()
    {
        // Get all attendance records with member + trainer info
        $attendances = Attendance::with(['member.attendances', 'trainer'])->latest()->get();

        // Pass to view
        return view('admin.attendance', compact('attendances'));
    }

    // ✅ Check In
    public function checkIn(Request $request, $memberId)
    {
        $request->validate(['trainer_id' => 'nullable|exists:trainers,id']);

        // Get today’s first attendance for this member
        $today = Carbon::today();
        $attendance = Attendance::where('member_id', $memberId)
            ->whereDate('check_in_time', $today)
            ->first();

        if (!$attendance) {
            // Create new record if none today
            Attendance::create([
                'member_id' => $memberId,
                'trainer_id' => $request->trainer_id,
                'check_in_time' => now(),
                'status' => 'Checked In',
            ]);
        } else {
            // If already checked in today
            return back()->with('error', 'Member has already checked in today.');
        }

        return back()->with('success', 'Member checked in successfully.');
    }

    // ✅ Check Out
    public function checkOut($memberId)
    {
        $today = Carbon::today();
        $attendance = Attendance::where('member_id', $memberId)
            ->whereDate('check_in_time', $today)
            ->whereNull('check_out_time')
            ->first();

        if ($attendance) {
            $attendance->update([
                'check_out_time' => now(),
                'status' => 'Checked Out',
            ]);
        } else {
            return back()->with('error', 'No active check-in found for today.');
        }

        return back()->with('success', 'Member checked out successfully.');
    }

    // ✅ Reset Daily Attendance (keeps records, only resets eligibility)
    public function resetDailyAttendance()
    {
        // This doesn't delete or overwrite records — it just marks older open ones as done
        Attendance::whereDate('check_in_time', '<', Carbon::today())
            ->whereNull('check_out_time')
            ->update([
                'check_out_time' => Carbon::today(),
                'status' => 'Auto Checked Out',
            ]);

        return response()->json(['message' => 'Daily attendance reset successfully.']);
    }
}
