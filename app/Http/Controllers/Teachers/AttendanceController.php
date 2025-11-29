<?php

namespace App\Http\Controllers\Teachers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Student;
use App\Models\Attendance;
use Illuminate\Support\Facades\Auth;

class AttendanceController extends Controller
{
    // Show attendance page
    public function index()
    {
        $teacher = Auth::user()->teacher;

        if (!$teacher) {
            return redirect()->route('dashboard')->with('error', 'Please create your teacher profile first.');
        }

        $students = Student::all(); // Optionally, you can filter students by class or subject

        return view('teachers.attendance.index', compact('students'));
    }

    // Mark attendance
    public function mark(Request $request)
    {
        $teacher = Auth::user()->teacher;

        if (!$teacher) {
            return redirect()->route('dashboard')->with('error', 'Please create your teacher profile first.');
        }

        $date = $request->date;
        $statuses = $request->status; // array: student_id => status

        foreach ($statuses as $student_id => $status) {
            Attendance::updateOrCreate(
                [
                    'student_id' => $student_id,
                    'teacher_id' => $teacher->id,
                    'date' => $date
                ],
                ['status' => $status]
            );
        }

        return redirect()->back()->with('success', 'Attendance marked successfully!');
    }

    // Generate attendance report
    public function report(Request $request)
    {
        $teacher = Auth::user()->teacher;

        if (!$teacher) {
            return redirect()->route('dashboard')->with('error', 'Please create your teacher profile first.');
        }

        $date = $request->date ?? now()->toDateString();

        // Get all students with their attendance for this teacher and date
        $students = Student::with(['attendances' => function($query) use ($teacher, $date) {
            $query->where('teacher_id', $teacher->id)
                  ->where('date', $date);
        }])->get();

        return view('teachers.attendance.report', compact('students', 'date'));
    }
}
