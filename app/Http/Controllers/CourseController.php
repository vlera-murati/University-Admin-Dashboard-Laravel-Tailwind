<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Course;
use App\Models\User;

class CourseController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $all=Course::all();
        return view('course.index',[
            'all'=>$all
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $professor=User::role('professor')->get();
        return view('courses.create',compact('professor'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'title'=>'required',
            'description'=>'required',
            'professor_id'=>'required'
        ]);

        $find=$request->except("_token");

        Course::create($find);

        return redirect()->route('admin.index');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $course=Course::find($id);
        return view('courses.show',[
            'find'=>$course
        ]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
{
    $course = Course::find($id); 
    $professor=User::role('professor')->get();
    return view('courses.edit', compact('course','professor')); 
}


    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $data=$request->except("_token");
        $course=Course::find($id);
        $course->update($data);

        return redirect()->route('admin.index');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
         $find=Course::find($id);
         $find->delete();
         return redirect()->route('admin.index');
    }
}
