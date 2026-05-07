<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\SchoolYear;
use App\Models\System;

class SchoolYearController extends Controller
{
    public function __construct()
    {
        $system = System::first();
        view()->share('system', $system);
    }
    public function index()
    {
        return view('school_year');
    }

    public function data()
    {
        $school_years = SchoolYear::all();
        return response()->json([
            'code' => 001,
            'status' => 'success',
            'data' => $school_years,
        ]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'year_start' => 'required|integer',
            'year_end' => 'required|integer',
            'status' => 'required|string|max:255',
        ]);

        if ($request->status === 'active') {
            SchoolYear::where('status', 'active')->update(['status' => 'inactive']);
        }

        $school_year = new SchoolYear();
        $school_year->year_start = $request->year_start;
        $school_year->year_end = $request->year_end;
        $school_year->status = $request->status;

        if ($school_year->save()) {
            return response()->json([
                'code' => 001,
                'status' => 'success',
                'message' => 'School year created successfully',
            ]);
        } else {
            return response()->json([
                'code' => 002,
                'status' => 'error',
                'message' => 'Failed to create school year',
            ]);
        }
    }

    public function edit($id)
    {
        $school_year = SchoolYear::find($id);
        if ($school_year) {
            return response()->json([
                'code' => 001,
                'status' => 'success',
                'data' => $school_year,
            ]);
        } else {
            return response()->json([
                'code' => 002,
                'status' => 'error',
                'message' => 'School year not found',
            ]);
        }
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'year_start' => 'required|integer',
            'year_end' => 'required|integer',
            'status' => 'required|string|max:255',
        ]);

        $school_year = SchoolYear::find($id);
        if ($school_year) {
            if ($request->status === 'active') {
                SchoolYear::where('status', 'active')->update(['status' => 'inactive']);
            }
            $school_year->year_start = $request->year_start;
            $school_year->year_end = $request->year_end;
            $school_year->status = $request->status;

            if ($school_year->save()) {
                return response()->json([
                    'code' => 001,
                    'status' => 'success',
                    'message' => 'School year updated successfully',
                ]);
            } else {
                return response()->json([
                    'code' => 002,
                    'status' => 'error',
                    'message' => 'Failed to update school year',
                ]);
            }
        } else {
            return response()->json([
                'code' => 002,
                'status' => 'error',
                'message' => 'School year not found',
            ]);
        }
    }

    public function destroy($id)
    {
        $school_year = SchoolYear::find($id);
        if ($school_year) {
            if ($school_year->delete()) {
                return response()->json([
                    'code' => 001,
                    'status' => 'success',
                    'message' => 'School year deleted successfully',
                ]);
            } else {
                return response()->json([
                    'code' => 002,
                    'status' => 'error',
                    'message' => 'Failed to delete school year',
                ]);
            }
        } else {
            return response()->json([
                'code' => 002,
                'status' => 'error',
                'message' => 'School year not found',
            ]);
        }
    }
}
