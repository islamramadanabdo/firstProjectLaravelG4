<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Doctor;
use GrahamCampbell\ResultType\Success;
use Illuminate\Http\Request;
use Validator;

class DoctorsController extends Controller
{
    public function index()
    {
        $doctors = Doctor::with("students")->get();

        $data = [
            "message" => "success",
            "data" => $doctors
        ];

        return response()->json($data , 200);
    }


    public function show($id){
        $doctor = Doctor::find($id);

        if(!$doctor){
             $data =[
                "message" => "failed",
                "data"    => "doctor id not found"
            ];

            return response()->json($data , 422);
        }

        $data =[
            "message" => "success",
            "data"    =>$doctor
        ];

        return response()->json($data , 200);
    }

    public function store(Request $request)
    {

        $validated =   Validator::make($request->all() , [
                            "name"       => "required|string|min:3|max:100|unique:doctors,name",
                            "address"    => "required|string|min:3|max:100",
                            "age"        => "required|integer|min:25|max:120",
                            "gender"     => "required|string|in:male,female",
                            "salary"  => "required|integer"
                        ]);


        if( $validated->fails() ){

            $data = [
                "message" => "failed",
                "data"    => $validated->errors(),
            ];

            return response()->json($data , 422);
        }


        $doctor = Doctor::create($request->all());

        $data=[
            "masseage" => "Doctor Added Successfully",
            "data"     => $doctor
        ];

        return response()->json($data , 200);
    }


    public function update(Request $request, string $id)
    {

        $validated =   Validator::make($request->all() , [
                            "name"       => "required|string|min:3|max:100",
                            "address"    => "required|string|min:3|max:100",
                            "age"        => "required|integer|min:25|max:120",
                            "gender"     => "required|string|in:male,female",
                            "salary"  => "required|integer"
                        ]);


        if( $validated->fails() ){

            $data = [
                "message" => "failed",
                "data"    => $validated->errors(),
            ];

            return response()->json($data , 422);
        }


        $doctor  = Doctor::find($id);
        $doctor->update($request->all());

        $data = [
            "message" => "success",
            "data"     => $doctor
        ];
        return response()->json($data , 200);

    }

    public function destroy(string $id)
    {

        Doctor::find($id)->delete();


        $data = [
            "message" => "success",
            "data" => "doctors Deleted Susccessfully"
        ];

        return response()->json($data , 200);

    }
}

