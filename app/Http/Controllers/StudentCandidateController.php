<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\System;
use App\Models\Student;
use App\Models\SchoolYear;
use App\Models\Branch;
use App\Models\User;
use App\Models\Parents;


class StudentCandidateController extends Controller
{
    public function __construct()
    {
        $system = System::first();
        view()->share('system', $system);
    }
    public function index()
    {
        $branches = Branch::all();
        $schoolYears = SchoolYear::all();
        return view('student', [
            'branches' => $branches,
            'schoolyears' => $schoolYears,
        ])->with('success', session('success'))->with('error', session('error'));
    }

    public function create()
    {
        return view('student_candidate.create');
    }

    public function store(Request $request)
    {
        // Logic to store student candidate data
        return redirect()->route('student_candidate.index')->with('success', 'Student candidate created successfully.');
    }

    public function data(Request $request)
    {
        $branches = $request->input('branches', []);
        $schoolYears = $request->input('school_years', []);

        $query = Student::with('branch', 'school_year', 'jenjang');

        if (!empty($branches)) {
            $query->whereIn('sekolah', $branches);
        }

        if (!empty($schoolYears)) {
            $query->whereIn('tahun_ajaran', $schoolYears);
        }

        $students = $query->get();

        return response()->json([
            'code' => 1,
            'status' => 'success',
            'data' => $students,
        ]);
    }

    public function show($id)
    {
        return view('student_candidate.show', compact('id'));
    }

    public function edit($id)
    {
        return view('student_candidate.edit', compact('id'));
    }

    public function update(Request $request, $id)
    {
        // Logic to update student candidate data
        return redirect()->route('student_candidate.index')->with('success', 'Student candidate updated successfully.');
    }

    public function destroy($id)
    {
        // Logic to delete student candidate data
        return redirect()->route('student_candidate.index')->with('success', 'Student candidate deleted successfully.');
    }

    public function indexadmin()
    {
        $User = User::where('id', session('user_id'))->first();
        $students = Student::where('sekolah', $User->branch_id)
        ->limit(10)
        ->get();
        return view('admin/student');
    }

    public function data2(){
        $User = User::where('id', session('user_id'))->first();
        $students = Student::with('branch', 'school_year', 'jenjang', 'parents')->where('sekolah', $User->branch_id)->get();
        return response()->json([
            'code' => 1,
            'status' => 'success',
            'data' => $students,
        ]);
    }
}
