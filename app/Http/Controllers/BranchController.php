<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Branch;
use App\Models\System;

class BranchController extends Controller
{
    public function __construct()
    {
        $system = System::first();
        view()->share('system', $system); // Membagikan data 'system' ke seluruh view
    }

    public function index()
    {
        return view('branch');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'npsn' => 'required|string|max:255',
            'subject' => 'required|string|max:255',
            'address' => 'required|string|max:255',
            'phone' => 'required|string|max:255',
            'map_location' => 'required|string|max:255',
        ]);
        $branch = new Branch();
        $branch->title = $request->name;
        $branch->npsn = $request->npsn;
        $branch->subject = $request->subject;
        $branch->address = $request->address;
        $branch->contact = $request->phone;
        $branch->maplocation = $request->map_location;
        if ($branch->save()) {
            return response()->json([
                'code' => 001,
                'status' => 'success',
                'message' => 'Branch created successfully',
            ]);
        } else {
            return response()->json([
                'code' => 002,
                'status' => 'error',
                'message' => 'Failed to create branch',
            ]);
        }
    }

    public function data()
    {
        $branches = Branch::all();
        return response()->json([
            'code' => 001,
            'status' => 'success',
            'data' => $branches,
        ]);
    }

    public function edit($id)
    {
        $branch = Branch::find($id);
        if ($branch) {
            return response()->json([
                'code' => 001,
                'status' => 'success',
                'data' => $branch,
            ]);
        } else {
            return response()->json([
                'code' => 002,
                'status' => 'error',
                'message' => 'Branch not found',
            ]);
        }
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'npsn' => 'required|string|max:255',
            'subject' => 'required|string|max:255',
            'address' => 'required|string|max:255',
            'phone' => 'required|string|max:255',
            'map_location' => 'required|string|max:255',
        ]);
        $branch = Branch::find($id);
        if ($branch) {
            $branch->title = $request->name;
            $branch->npsn = $request->npsn;
            $branch->subject = $request->subject;
            $branch->address = $request->address;
            $branch->contact = $request->phone;
            $branch->maplocation = $request->map_location;
            if ($branch->save()) {
                return response()->json([
                    'code' => 001,
                    'status' => 'success',
                    'message' => 'Branch updated successfully',
                ]);
            } else {
                return response()->json([
                    'code' => 002,
                    'status' => 'error',
                    'message' => 'Failed to update branch',
                ]);
            }
        } else {
            return response()->json([
                'code' => 002,
                'status' => 'error',
                'message' => 'Branch not found',
            ]);
        }
    }
    
    public function destroy($id)
    {
        $branch = Branch::find($id);
        if ($branch) {
            if ($branch->delete()) {
                return response()->json([
                    'code' => 001,
                    'status' => 'success',
                    'message' => 'Branch deleted successfully',
                ]);
            } else {
                return response()->json([
                    'code' => 002,
                    'status' => 'error',
                    'message' => 'Failed to delete branch',
                ]);
            }
        } else {
            return response()->json([
                'code' => 002,
                'status' => 'error',
                'message' => 'Branch not found',
            ]);
        }
    }
}
