<?php

namespace App\Http\Controllers;

use App\Models\Doctor;
use Illuminate\Http\Request;

class DoctorsController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        // $doctors = Doctor::all();
        $doctors = Doctor::with("students")->get();

        // dd($doctors);

        return view("doctors.list" , compact(['doctors']));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view("doctors.add");
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        Doctor::create($request->all());

        return redirect()->route("doctors.index");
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

        if( auth()->user()->role != "admin" ){
            return redirect()->route("notauth");
        }

        $doctor = Doctor::find($id);

        return view("doctors.edit" , compact("doctor"));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        if( auth()->user()->role != "admin" ){
            return redirect()->route("notauth");
        }


        $doctor  = Doctor::find($id);
        $doctor->update($request->all());
        return redirect()->route("doctors.index");
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        if( auth()->user()->role != "admin" ){
            return redirect()->route("notauth");
        }

        
        Doctor::find($id)->delete();
        return redirect()->route("doctors.index");
    }
}
