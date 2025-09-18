<?php

namespace App\Http\Controllers;

use App\Models\Doctor;
use App\Models\Student;
use DB;
use Illuminate\Http\Request;

class StudnetController extends Controller
{
     /**
     * Display a listing of the resource.
     */
    public function index()
    {
        // $students = Student::all();
        $students = Student::with("doctor")->get();

        // dd($students);


        return view("students.list" , compact(['students']));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $doctors = Doctor::all();
        return view("students.add" , compact(['doctors']));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {

        $request->validate([
            "name"       => "required|string|min:3|max:100",
            "address"    => "required|string|min:3|max:100",
            "age"        => "required|integer|min:17|max:120",
            "gender"     => "required|string",
            "doctor_id"  => "required|integer|exists:doctors,id"
        ]);

        Student::create($request->all());

        return redirect()->route("students.index");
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
    public function edit(string $id)
    {
        $student = Student::find($id);
        $doctors = Doctor::all();

        return view("students.edit" , compact(["student" , "doctors"]));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {

        $student  = Student::find($id);
        $student->update($request->all());
        return redirect()->route("students.index");
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        Student::find($id)->delete();
        return redirect()->route("student.index");
    }
}
