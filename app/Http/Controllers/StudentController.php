<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreStudentRequest;
use App\Http\Requests\UpdateStudentRequest;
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
     *
     */
    public function create()
    {
        return view('students.create');
    }

    /**
     *Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'StudentID' => 'required|unique:students',
            'StudentName' => 'required',
            'Roll' => 'required',
            'Section' => 'required',
            'Status' => 'required',
        ]);
        Student::create($request->all());
        return redirect()->route('students.index')->with('success', 'Student added successfully!');
    }


    public function edit($id)
    {
        $student = Student::findOrFail($id);
        return view('students.edit', compact('student'));
    }


    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $student = Student::findOrFail($id);
        $student->update($request->all());
        return redirect()->route('students.index')->with('success', 'Student updated successfully!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        Student::findOrFail($id)->delete();
        return redirect()->route('students.index')->with('success', 'Student deleted successfully!');
    }
}
