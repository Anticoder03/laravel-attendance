<?php
namespace App\Http\Controllers;
use App\Models\Teacher;
use Illuminate\Http\Request;

class TeacherController extends Controller
{
    public function index()
    {
        $teachers = Teacher::all();
        return view('teachers.index', compact('teachers'));
    }

    public function create()
    {
        return view('teachers.create');
    }

   public function store(Request $request)
{
    $request->validate([
        'name' => 'required',
        'email' => 'required|email|unique:teachers',
        'employee_id' => 'required|unique:teachers',
    ]);

    // Link the teacher to the logged-in user
    Teacher::create([
        'name' => $request->name,
        'email' => $request->email,
        'employee_id' => $request->employee_id,
        'user_id' => auth()->id(),
    ]);

    return redirect()->route('teachers.index')->with('success', 'Teacher added successfully!');
}


    public function edit(Teacher $teacher)
    {
        return view('teachers.edit', compact('teacher'));
    }

    public function update(Request $request, Teacher $teacher)
    {
        $request->validate([
            'name' => 'required',
            'email' => 'required|email|unique:teachers,email,' . $teacher->id,
            'employee_id' => 'required|unique:teachers,employee_id,' . $teacher->id,
        ]);

        $teacher->update($request->all());

        return redirect()->route('teachers.index')->with('success', 'Teacher updated successfully!');
    }

    public function destroy(Teacher $teacher)
    {
        $teacher->delete();
        return redirect()->route('teachers.index')->with('success', 'Teacher deleted successfully!');
    }
    
}
