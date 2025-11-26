<?php

namespace App\Http\Controllers;

use App\Models\Patient;
use App\Models\Doctor;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PatientController extends Controller
{
    /**
     * Display a listing of the Patients (Dashboard).
     */
    public function index()
    {
        // Eager load the 'doctor' relationship to avoid N+1 query problem
        $patients = Patient::with('doctor')->latest()->get();
        $doctors = Doctor::all(['id', 'name']); // Need list of doctors for the 'Add/Edit' forms

        // Statistics for the Dashboard cards
        $totalPatients = $patients->count();
        $totalDoctors = $doctors->count();
        // Dynamic stat: Patients currently assigned a doctor
        $assignedPatients = Patient::whereNotNull('doctor_id')->count();
        
        // This view will be the main Dashboard
        return view('dashboard', compact('patients', 'doctors', 'totalPatients', 'totalDoctors', 'assignedPatients'));
    }

    /**
     * Store a newly created Patient record in storage.
     */
    public function store(Request $request)
    {
        // Form Validation (Required feature)
        $request->validate([
            'first_name' => 'required|string|max:50',
            'last_name' => 'required|string|max:50',
            'date_of_birth' => 'required|date',
            'gender' => 'nullable|string|max:10',
            'condition' => 'required|string|max:150',
            'doctor_id' => 'nullable|exists:doctors,id',
        ]);

        // Create the new Patient record
        Patient::create($request->all());

        // Success message after submission (Required feature)
        return back()->with('success', 'Patient record created successfully!');
    }

    /**
     * Update the specified Patient record in storage.
     */
    public function update(Request $request, Patient $patient)
    {
        // Validation on update (Required feature)
        $request->validate([
            'first_name' => 'required|string|max:50',
            'last_name' => 'required|string|max:50',
            'date_of_birth' => 'required|date',
            'gender' => 'nullable|string|max:10',
            'condition' => 'required|string|max:150',
            'doctor_id' => 'nullable|exists:doctors,id',
        ]);

        // Update all fields including relationship (Required feature)
        $patient->update($request->all());

        // Success message
        return back()->with('success', 'Patient record updated successfully!');
    }

    /**
     * Remove the specified Patient record from storage.
     */
    public function destroy(Patient $patient)
    {
        // Removes record from database (Required feature)
        $patient->delete();

        // Success message
        return back()->with('success', 'Patient record deleted successfully!');
    }
}