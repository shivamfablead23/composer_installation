<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Student;

class StudentController extends Controller
{
    // READ - Display all students
    public function index()
    {
        $students = Student::all();

        return view('students.index', compact('students'));
    }

    // CREATE - Show form
    public function create()
    {
        return view('students.create');
    }

    // STORE - Insert student
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'email' => 'required|email|unique:students,email',
            'age' => 'required|integer'
        ]);

        Student::create($request->only('name', 'email', 'age'));

        return redirect()->route('students.index')
            ->with('success', 'Student added successfully!');
    }

    // EDIT - Show edit form
    public function edit($id)
    {
        $student = Student::findOrFail($id);

        return view('students.edit', compact('student'));
    }

    // UPDATE - Update student
    public function update(Request $request, $id)
    {
        $student = Student::findOrFail($id);

        $request->validate([
            'name' => 'required',
            'email' => 'required|email|unique:students,email,' . $student->id,
            'age' => 'required|integer'
        ]);

        $student->update($request->only('name', 'email', 'age'));

        return redirect()->route('students.index')
            ->with('success', 'Student updated successfully!');
    }

    // DELETE - Delete student
    public function destroy($id)
    {
        $student = Student::findOrFail($id);

        $student->delete();

        return redirect()->route('students.index')
            ->with('success', 'Student deleted successfully!');
    }
}
