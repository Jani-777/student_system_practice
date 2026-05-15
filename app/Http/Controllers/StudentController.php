<?php

namespace App\Http\Controllers;

use App\Models\Student;
use Illuminate\Http\Request;

class StudentController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $students = Student::all();
        return view('students.index', compact('students'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $data = $request->validate([
            'student_id' => 'required|unique:students',
            'name' => 'required',
            'course' => 'required'
        ]);
        Student::create($data);
        return back()->with('Success', 'Student added!');
    }

    /**
     * Display the specified resource.
     */
    public function show(Student $student)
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
        $data = $request->validate([
        'student_id' => 'required|unique:students,student_id,' . $student->id,
        'name' => 'required',
        'course' => 'required'
    ]);

    $student->update($data);
    return redirect()->route('students.index')->with('success', 'Updated!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Student $student)
    {
        $student->delete();
        return back();
    }

    public function export()
    {
        $fileName = "students_" . date('Ymd_Hi') . ".csv";
        
        // Headers - This tells the browser to download the file
        header("Content-Type: text/csv");
        header("Content-Disposition: attachment; filename=$fileName");

        $file = fopen('php://output', 'w');
        
        // 1. Column Titles
        fputcsv($file, ['ID', 'Student ID', 'Name', 'Course']);

        // 2. Data Rows
        foreach (Student::all() as $s) {
            fputcsv($file, [$s->id, $s->student_id, $s->name, $s->course]);
        }

        fclose($file);
        exit; // Crucial: stops Laravel from sending extra HTML
    }
}
