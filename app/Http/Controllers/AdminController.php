<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Course;
use Illuminate\Support\Facades\Hash;

class AdminController extends Controller
{
   

    // Dashboard
    public function index()
{
    $professors = User::role('professor')->get();

    $students = User::role('student')->get();

    $courses = Course::all();

    return view('admin.index', compact('professors', 'students', 'courses'));
}


    public function createProfessor()
    {
        return view('admin.create_professor');
    }

    public function storeProfessor(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email'=> 'required|email|unique:users,email',
            'password' => 'required|string|min:6',
        ]);

        $professor = User::create([
            'name' => $request->name,
            'email'=> $request->email,
            'password' => Hash::make($request->password),
        ]);

        $professor->assignRole('professor');

        return redirect()->route('admin.index')->with('success', 'Profesor u krijua me sukses!');
    }

    public function createStudent()
    {
        return view('admin.create_student');
    }

    public function storeStudent(Request $request)
    {
        $request->validate([
            'name'=>'required|string|max:255',
            'email'=>'required|email|unique:users,email',
            'password'=>'required|string|min:6'
        ]);

        $student = User::create([
            'name' => $request->name,
            'email'=> $request->email,
            'password' => Hash::make($request->password),
        ]);

        $student->assignRole('student');

        return redirect()->route('admin.index')->with('success', 'Studenti u krijua me sukses!');
    }

    public function createCourse()
    {
        $professors = User::role('professor')->get();
        return view('admin.create_course', compact('professors'));
    }

    public function storeCourse(Request $request)
    {
        $request->validate([
            'title'=>'required|string|max:255',
            'description'=>'required|string',
            'professor_id'=>['required','exists:users,id']
        ]);

        $professor = User::find($request->professor_id);
        if (!$professor->hasRole('professor')) {
            return back()->withErrors(['professor_id' => 'Zgjidh një profesor të vlefshëm']);
        }

        Course::create($request->only('title','description','professor_id'));

        return redirect()->route('admin.index')->with('success', 'Lënda u krijua me sukses!');
    }

    public function editCourse($id)
    {
        $course = Course::findOrFail($id);
        $professors = User::role('professor')->get();
        return view('admin.edit_course', compact('course','professors'));
    }

    public function updateCourse(Request $request, $id)
    {
        $request->validate([
            'title'=>'required|string|max:255',
            'description'=>'required|string',
            'professor_id'=>['required','exists:users,id']
        ]);

        $professor = User::find($request->professor_id);
        if (!$professor->hasRole('professor')) {
            return back()->withErrors(['professor_id' => 'Zgjidh një profesor të vlefshëm']);
        }

        $course = Course::findOrFail($id);
        $course->update($request->only('title','description','professor_id'));

        return redirect()->route('admin.index')->with('success', 'Lënda u përditësua me sukses!');
    }

    public function destroyCourse($id)
    {
        $course = Course::findOrFail($id);
        $course->delete(); 
        return redirect()->route('admin.index')->with('success', 'Lënda u fshi me sukses!');
    }
}
