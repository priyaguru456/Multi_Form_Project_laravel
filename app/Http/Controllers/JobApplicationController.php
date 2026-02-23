<?php

namespace App\Http\Controllers;

use App\Models\JobApplication;
use Illuminate\Http\Request;

class JobApplicationController extends Controller
{
    // ⭐ STEP 1 — PERSONAL
    public function step1()
    {
        return view('step1');
    }

    public function step1post(Request $r)
    {
        session([
            'name' => $r->name,
            'email' => $r->email,
            'phone' => $r->phone,
            'parent_name' => $r->parent_name,
            'dob' => $r->dob,
            'gender' => $r->gender,
            'address' => $r->address,
            'city' => $r->city,
            'state' => $r->state,
            'pincode' => $r->pincode
        ]);

        return redirect('/step2');
    }

    // ⭐ STEP 2 — EDUCATION
    public function step2()
    {
        return view('step2');
    }

    public function step2post(Request $r)
    {
        session([
            'qualification' => $r->qualification,
            'course' => $r->course,
            'college' => $r->college,
            'year' => $r->year,
            'marks' => $r->marks,
            'school10' => $r->school10,
            'marks10' => $r->marks10,
            'school12' => $r->school12,
            'marks12' => $r->marks12
        ]);

        return redirect('/step3');
    }

    // ⭐ STEP 3 — EXPERIENCE
    public function step3()
    {
        return view('step3');
    }

    public function step3post(Request $r)
    {
        session([
            'position' => $r->position,
            'company' => $r->company,
            'location' => $r->location,
            'start_date' => $r->start_date,
            'end_date' => $r->end_date,
            'experience' => $r->experience,
            'salary' => $r->salary,
            'description' => $r->description
        ]);

        return redirect('/step4');
    }

    // ⭐ STEP 4 — FINAL
    public function step4()
    {
        return view('step4');
    }

    // ⭐ FINAL SUBMIT — SAVE ALL DATA
    public function submit(Request $request)
    {
        JobApplication::create([

            // PERSONAL
            'name' => session('name'),
            'email' => session('email'),
            'phone' => session('phone'),
            'parent_name' => session('parent_name'),
            'dob' => session('dob'),
            'gender' => session('gender'),
            'address' => session('address'),
            'city' => session('city'),
            'state' => session('state'),
            'pincode' => session('pincode'),

            // EDUCATION
            'qualification' => session('qualification'),
            'course' => session('course'),
            'college' => session('college'),
            'year' => session('year'),
            'marks' => session('marks'),
            'school10' => session('school10'),
            'marks10' => session('marks10'),
            'school12' => session('school12'),
            'marks12' => session('marks12'),

            // EXPERIENCE
            'position' => session('position'),
            'company' => session('company'),
            'location' => session('location'),
            'start_date' => session('start_date'),
            'end_date' => session('end_date'),
            'experience' => session('experience'),
            'salary' => session('salary'),
            'description' => session('description'),

            // FINAL
            'skills' => $request->skills,
            'languages' => $request->languages,
            'portfolio' => $request->portfolio,
            'preferred_location' => $request->preferred_location
        ]);

        session()->flush(); // clear after submit

        return redirect('/success');
    }

    // ⭐ SUCCESS PAGE
    public function success()
    {
        return view('success');
    }

    // ⭐ ADMIN PANEL
    public function admin()
    {
        $data = JobApplication::latest()->get();
        return view('admin', compact('data'));
    }
}