<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Student;
use App\Models\Attendance;


class AttendanceController extends Controller
{
    public function index()
{
    $students = Student::all();
    return view('attendance.index', compact('students'));
}

public function mark(Request $request)
{
    $date = $request->date;
    $statuses = $request->status; // array: student_id => status

    foreach ($statuses as $student_id => $status) {
        Attendance::updateOrCreate(
            ['student_id' => $student_id, 'date' => $date],
            ['status' => $status]
        );
    }

    return redirect()->back()->with('success', 'Attendance marked successfully!');
}
public function report(Request $request)
{
    $date = $request->date ?? now()->toDateString(); // default to today

    $students = \App\Models\Student::with(['attendances' => function($query) use ($date) {
        $query->where('date', $date);
    }])->get();

    return view('attendance.report', compact('students', 'date'));
}
public function monthlyReport(Request $request)
{
    $month = $request->month ?? now()->format('Y-m'); // default current month
    $start = \Carbon\Carbon::parse($month . '-01');
    $end = $start->copy()->endOfMonth();
    
    $students = \App\Models\Student::with(['attendances' => function($query) use ($start, $end) {
        $query->whereBetween('date', [$start->toDateString(), $end->toDateString()]);
    }])->get();

    $daysInMonth = $start->daysInMonth;

    return view('attendance.monthly_report', compact('students', 'month', 'daysInMonth', 'start'));
}

}
