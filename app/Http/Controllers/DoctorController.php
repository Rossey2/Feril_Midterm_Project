<?php

namespace App\Http\Controllers;

use App\Models\Doctor;
use Illuminate\Http\Request;

class DoctorController extends Controller
{
    /**
     * Display a listing of the Doctors (Secondary Management Page).
     */
    public function index()
    {
        // Load Doctors and eagerly load the count of related patients
        $doctors = Doctor::withCount('patients')->latest()->get();

        // This view will be the secondary management page (doctors/index)
        return view('doctors', compact('doctors'));
    }

    /**
     * Store a newly created Doctor record in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:100',
            // Email must be unique for the doctors table (Migration requirement)
            'email' => 'required|email|unique:doctors,email', 
            'specialization' => 'required|string|max:100',
            'phone' => 'nullable|string|max:20',
        ]);

        Doctor::create($request->all());

        return back()->with('success', 'Doctor record created successfully!');
    }

    /**
     * Update the specified Doctor record in storage.
     */
    public function update(Request $request, Doctor $doctor)
    {
        $request->validate([
            'name' => 'required|string|max:100',
            // Email must be unique, ignoring the current doctor's ID
            'email' => 'required|email|unique:doctors,email,' . $doctor->id,
            'specialization' => 'required|string|max:100',
            'phone' => 'nullable|string|max:20',
        ]);

        $doctor->update($request->all());

        return back()->with('success', 'Doctor record updated successfully!');
    }

    /**
     * Remove the specified Doctor record from storage.
     */
    public function destroy(Doctor $doctor)
    {
        // When a doctor is deleted, the 'doctor_id' in related patients will be set to NULL (onDelete('set null'))
        $doctor->delete();

        return back()->with('success', 'Doctor record and related patient assignments reset successfully!');
    }
}