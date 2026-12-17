<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreStudentRequest;
use App\Http\Requests\UpdateStudentRequest;
use App\Models\Student;
use Illuminate\Http\Request;

class StudentController extends Controller
{
    // Display only the student page
    public function index()
    {
        return view('student.list');
    }

    // Workshop 5: Fetch student data with search and pagination
    public function data(Request $request)
    {
        $search = $request->input('search', '');

        $page = max(1, (int) $request->input('page', 1));

        $perPage = 10;

        $query = Student::query();

        // Search by name, email or phone
        if ($search !== '') {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'LIKE', '%' . $search . '%')
                    ->orWhere('email', 'LIKE', '%' . $search . '%')
                    ->orWhere('phone', 'LIKE', '%' . $search . '%');
            });
        }

        // Count matching students
        $totalStudents = (clone $query)->count();

        // Calculate the last page
        $lastPage = max(1, (int) ceil($totalStudents / $perPage));

        // Make sure requested page is valid
        $page = min($page, $lastPage);

        // Get students for the requested page
        $students = $query
            ->latest()
            ->take($perPage)
            ->skip(($page - 1) * $perPage)
            ->get();

        // Return JSON response
        return response()->json([
            'students' => $students,
            'current_page' => $page,
            'last_page' => $lastPage,
        ]);
    }

    public function create()
    {
        return view('student.create');
    }

    public function store(StoreStudentRequest $request)
    {
        $student = Student::create($request->validated());

        return redirect()
            ->route('students.index')
            ->with('success', "Student {$student->name} created successfully!");
    }

    public function show(Student $student)
    {
        return view('student.detail', [
            'student' => $student,
        ]);
    }

    public function edit(Student $student)
    {
        return view('student.edit', [
            'student' => $student,
        ]);
    }

    public function update(UpdateStudentRequest $request, Student $student)
    {
        $student->update($request->validated());

        return redirect()
            ->route('students.show', $student)
            ->with('success', 'Student updated successfully!');
    }

    public function destroy(Student $student)
    {
        $student->delete();

        return redirect()
            ->route('students.index')
            ->with('success', 'Student deleted successfully!');
    }
}
