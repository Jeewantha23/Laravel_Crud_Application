<?php

namespace App\Http\Controllers;

use App\Models\Patient;
use Illuminate\Http\Request;

class PatientController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
     $patients = Patient::get();
     return view ('Patients.index',compact('patients'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
         return view ('Patients.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        
        $request->validate([
         "firstName" => "required",
         "lastName" => "required",
         "dob" => "required",
         "phoneNumber" => "required",
         "email" => "required",
         "nationalId" =>"required",
         "address" =>"required"


        ]);

        Patient::create([
         "first_name" =>$request->firstName,
         "last_name" =>$request->lastName,
         "date_of_birth" =>$request->dob,
         "phoneNumber" =>$request->phoneNumber,
         "email" => $request->email,
         "national_id" => $request->nationalId,
         "address" => $request->address



        ]);

        return redirect()->route('Patients.index')->with('success', 'Patients are Created Successfully');
    }

    /**
     * Display the specified resource.
     */
    public function show(Patient $patient,$id)
    {
     $patient = Patient::find($id);
     return view ('Patients.show',compact('patient'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Patient $patient,$id)
    {
      $patient = Patient::find($id);

    return view ('Patients.edit',compact('patient'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Patient $patient,$id)
    {
          $request->validate([
         "firstName" => "required",
         "lastName" => "required",
         "dob" => "required",
         "phoneNumber" => "required",
         "email" => "required",
         "nationalId" =>"required",
         "address" =>"required"


        ]);

       $patient = Patient::find($id);

         $patient->update([
         "first_name" =>$request->firstName,
         "last_name" =>$request->lastName,
         "date_of_birth" =>$request->dob,
         "phoneNumber" =>$request->phoneNumber,
         "email" => $request->email,
         "national_id" => $request->nationalId,
         "address" => $request->address



        ]);

        return redirect()->route('Patients.index')->with('success', 'Patients are Updated Successfully');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Patient $patient,$id)
    {
            Patient::find($id)->delete();

        return redirect()->route('Patients.index')->with('success', 'Patients are Deleted Successfully');
    }
}
