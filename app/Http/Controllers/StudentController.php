<?php

namespace App\Http\Controllers;
use App\models\Student;
use Illuminate\Http\Request;

class StudentController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
{
    $students = \App\Models\Student::all();
    return view('students.index', compact('students'));
}


    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
         return view('students.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'roll_number' => 'required|unique:students',
            'email' => 'nullable|email|unique:students',
        ]);
     Student::create($request->only('name', 'email', 'roll_number'));

    return redirect()->route('students.index')->with('success', 'Student added successfully!');
}

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Student $student)
{
    return view('students.edit', compact('student'));
}


    /**
     * Update the specified resource in storage.
     */
  public function update(Request $request, Student $student)
{
    $request->validate([
        'name' => 'required',
        'roll_number' => 'required|unique:students,roll_number,' . $student->id,
        'email' => 'nullable|email|unique:students,email,' . $student->id,
    ]);

    $student->update($request->only('name', 'email', 'roll_number'));

    return redirect()->route('students.index')->with('success', 'Student updated successfully!');
}


    /**
     * Remove the specified resource from storage.
     */
   public function destroy(Student $student)
{
    $student->delete(); // delete the student from DB
    return redirect()->route('students.index')->with('success', 'Student deleted successfully!');
}

}
