<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Models\Student;

class StudentController extends Controller
{
public function adddata(Request $req)
{
    $student = new Student;
    $student->name = $req->name;
    $student->gender = $req->gender;
    $student->dob = $req->dob;
    $student->email = $req->email;
    $student->phone = $req->phone;
    $student->course = $req->course;
    $student->date_of_admission = $req->date_of_admission;
    $student->save();

    return back()->with('success', 'Student added successfully!');
}


 // Fetch all students
    public function fetch(Request $request)
{
    $query = Student::query();

    // Filter by gender
    if ($request->filled('gender')) {
        $query->where('gender', $request->gender);
    }

    // Filter by course
    if ($request->filled('course')) {
        $query->where('course', $request->course);
    }

    // Sorting
    if ($request->filled('sort')) {
        if ($request->sort === 'latest') {
            $query->orderBy('created_at', 'desc');
        } elseif ($request->sort === 'oldest') {
            $query->orderBy('created_at', 'asc');
        }
    }

    $students = $query->get();

    return view('dashboard', compact('students'));
}

}
