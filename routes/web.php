<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;
use App\Models\Student;
use App\Models\Course;


// ==========================================
// HOME PAGE
// ==========================================

Route::get('/', function () {

    return view('welcome');

});


// ==========================================
// STUDENT CRUD
// ==========================================


// DISPLAY STUDENT CREATION FORM

Route::get('/students/create', function () {

    return view('student.create');

});


// STORE NEW STUDENT

Route::post('/students', function (Request $request) {

    $validated = $request->validate([

        'name' => 'required|string|max:255',
        'email' => 'required|email|max:255|unique:students,email',
        'phone' => 'required|string|max:20',
        'address' => 'nullable|string|max:500',
        'date_of_birth' => 'nullable|date',

    ]);

    Student::create($validated);

    return redirect('/students')
        ->with('success', 'Student created successfully!');

});


// DISPLAY AND SEARCH STUDENTS

Route::get('/students', function (Request $request) {

    $query = Student::query();

    if ($request->filled('search')) {

        $search = $request->search;

        $query->where(function ($q) use ($search) {

            $q->where('name', 'LIKE', "%{$search}%")
                ->orWhere('email', 'LIKE', "%{$search}%")
                ->orWhere('phone', 'LIKE', "%{$search}%");

        });

    }

    $students = $query->get();

    return view('student.list', compact('students'));

});


// VIEW INDIVIDUAL STUDENT

Route::get('/students/{id}', function ($id) {

    $student = Student::findOrFail($id);

    return view('student.detail', compact('student'));

});


// DISPLAY EDIT STUDENT FORM

Route::get('/students/{id}/edit', function ($id) {

    $student = Student::findOrFail($id);

    return view('student.edit', compact('student'));

});


// UPDATE STUDENT

Route::put('/students/{id}', function (Request $request, $id) {

    $student = Student::findOrFail($id);

    $validated = $request->validate([

        'name' => 'required|string|max:255',
        'email' => 'required|email|max:255|unique:students,email,' . $id,
        'phone' => 'required|string|max:20',
        'address' => 'nullable|string|max:500',
        'date_of_birth' => 'nullable|date',

    ]);

    $student->update($validated);

    return redirect('/students')
        ->with('success', 'Student updated successfully!');

});


// DELETE STUDENT

Route::delete('/students/{id}', function ($id) {

    $student = Student::findOrFail($id);

    $student->delete();

    return redirect('/students')
        ->with('success', 'Student deleted successfully!');

});


// ==========================================
// COURSE CRUD
// ==========================================


// DISPLAY COURSE CREATION FORM

Route::get('/courses/create', function () {

    return view('course.create');

});


// STORE NEW COURSE

Route::post('/courses', function (Request $request) {

    $validated = $request->validate([

        'name' => 'required|string|max:255',
        'description' => 'required|string',
        'duration' => 'required|integer|min:1',
        'fee' => 'required|numeric|min:0',
        'difficulty' => 'required|in:Easy,Medium,Hard',
        'is_active' => 'required|boolean',

    ]);

    Course::create($validated);

    return redirect('/courses')
        ->with('success', 'Course created successfully!');

});


// DISPLAY AND SEARCH COURSES

Route::get('/courses', function (Request $request) {

    $query = Course::query();

    if ($request->filled('search')) {

        $search = $request->search;

        $query->where(function ($q) use ($search) {

            $q->where('name', 'LIKE', "%{$search}%")
                ->orWhere('description', 'LIKE', "%{$search}%")
                ->orWhere('difficulty', 'LIKE', "%{$search}%");

        });

    }

    $courses = $query->get();

    return view('course.list', compact('courses'));

});


// VIEW INDIVIDUAL COURSE

Route::get('/courses/{id}', function ($id) {

    $course = Course::findOrFail($id);

    return view('course.detail', compact('course'));

});


// DISPLAY EDIT COURSE FORM

Route::get('/courses/{id}/edit', function ($id) {

    $course = Course::findOrFail($id);

    return view('course.edit', compact('course'));

});


// UPDATE COURSE

Route::put('/courses/{id}', function (Request $request, $id) {

    $course = Course::findOrFail($id);

    $validated = $request->validate([

        'name' => 'required|string|max:255',
        'description' => 'required|string',
        'duration' => 'required|integer|min:1',
        'fee' => 'required|numeric|min:0',
        'difficulty' => 'required|in:Easy,Medium,Hard',
        'is_active' => 'required|boolean',

    ]);

    $course->update($validated);

    return redirect('/courses')
        ->with('success', 'Course updated successfully!');

});


// DELETE COURSE

Route::delete('/courses/{id}', function ($id) {

    $course = Course::findOrFail($id);

    $course->delete();

    return redirect('/courses')
        ->with('success', 'Course deleted successfully!');

});