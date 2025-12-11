<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Course;
use App\Models\User;
use App\Models\Homework;

class ProfessorController extends Controller
{
    public function index()
    {
        $professor = Auth::user();
        $courses = $professor->courses;
        $students=User::role('student')->get();
        return view('professor.index', compact( 'courses','students'));
    }

    public function addStudent($courseId)
    {
        $course = Course::findOrFail($courseId);
        $students = User::role('student')->get();

        return view('professor.add_student', compact('course', 'students'));
    }

    // Ruan regjistrimin e studentit
    public function storeStudent(Request $request, $courseId)
    {
        $request->validate([
            'student_id' => 'required|exists:users,id',
        ]);

        $course = Course::findOrFail($courseId);
        $studentId = $request->student_id;

        // Regjistron studentin në lëndë (many-to-many)
        $course->students()->syncWithoutDetaching([$studentId]);

        return redirect()->route('professor.index')->with('success', 'Studenti u regjistrua me sukses.');
    }

    // Form për shtimin e detyrave në një lëndë
    public function addHomework($courseId)
    {
        $course = Course::findOrFail($courseId);
        $students = $course->students; // studentët e regjistruar

        return view('professor.add_homework', compact('course', 'students'));
    }

  public function storeHomework(Request $request, $courseId)
{
    $request->validate([
        'title' => 'required|string|max:255',
        'description' => 'nullable|string',
        'deadline' => 'nullable|date',
    ]);

    $course = Course::findOrFail($courseId);

    // krijo detyrën
    $course->homeworks()->create([
        'title' => $request->title,
        'description' => $request->description,
        'deadline' => $request->deadline,
    ]);

    return redirect()->route('professor.index')->with('success', 'Detyra u shtua për të gjithë studentët e kursit.');
}


}
