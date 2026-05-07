<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\System;
use App\Models\Brochure;
use App\Models\Branch;

class BrochureController extends Controller
{
    public function __construct()
    {
        $system = System::first();
        view()->share('system', $system); // Membagikan data 'system' ke seluruh view
    }

    public function index()
    {
        return view('brochure', [
            'title' => 'Brochure',
            'branches' => Branch::all(),
        ]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'file' => 'required|file|mimes:pdf|max:2048',
            'type' => 'required|string',
            'branch_id' => 'required|integer|exists:branchs,id',
        ]);

        $brochure = new Brochure();
        $brochure->title = $request->input('title');
        $brochure->description = $request->input('description');
        $brochure->type = $request->input('type');
        $brochure->branch_id = $request->input('branch_id');

        if ($request->hasFile('file')) {
            $file = $request->file('file');
            $filename = time() . '_' . $request->input('type');
            $file->move(public_path('brochures'), $filename);
            $brochure->file_path = 'brochures/' . $filename;
        }

        $brochure->published_at = now();
        $brochure->published_by = auth()->user()->id;
        if ($brochure->save()) {
            return response()->json([
                'code' => 001,
                'status' => 'success',
                'message' => 'Brochure created successfully.',
            ]);
        } else {
            return respone()->json([
                'code' => 002,
                'status' => 'error',
                'message' => 'Failed to create brochure.',
            ]);
        }
    }

    public function data() {
        $brochures = Brochure::with(['branch', 'user'])->get();
        return response()->json([
            'code' => 001,
            'status' => 'success',
            'data' => $brochures,
        ]);
    }

    public function edit($id) {
        $brochure = Brochure::find($id);
        if ($brochure) {
            return response()->json([
                'code' => 001,
                'status' => 'success',
                'data' => $brochure,
            ]);
        } else {
            return response()->json([
                'code' => 002,
                'status' => 'error',
                'message' => 'Brochure not found.',
            ]);
        }
    }

    public function update(Request $request, $id) {
        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'type' => 'required|string',
            'branch_id' => 'required|integer|exists:branchs,id',
        ]);

        $brochure = Brochure::find($id);
        if ($brochure) {
            $brochure->title = $request->input('title');
            $brochure->description = $request->input('description');
            $brochure->type = $request->input('type');
            $brochure->branch_id = $request->input('branch_id');

            if ($request->hasFile('file')) {
                // Hapus file lama jika ada
                if ($brochure->file_path && file_exists(public_path($brochure->file_path))) {
                    unlink(public_path($brochure->file_path));
                }
                // Simpan file baru
                $file = $request->file('file');
                $filename = time() . '_' . $request->input('type');
                $file->move(public_path('brochures'), $filename);
                $brochure->file_path = 'brochures/' . $filename;
            }

            if ($brochure->save()) {
                return response()->json([
                    'code' => 001,
                    'status' => 'success',
                    'message' => 'Brochure updated successfully.',
                ]);
            } else {
                return response()->json([
                    'code' => 002,
                    'status' => 'error',
                    'message' => 'Failed to update brochure.',
                ]);
            }
        } else {
            return response()->json([
                'code' => 002,
                'status' => 'error',
                'message' => 'Brochure not found.',
            ]);
        }
    }

    public function destroy($id) {
        $brochure = Brochure::find($id);
        if ($brochure) {
            // Hapus file jika ada
            if ($brochure->file_path && file_exists(public_path($brochure->file_path))) {
                unlink(public_path($brochure->file_path));
            }
            if ($brochure->delete()) {
                return response()->json([
                    'code' => 001,
                    'status' => 'success',
                    'message' => 'Brochure deleted successfully.',
                ]);
            } else {
                return response()->json([
                    'code' => 002,
                    'status' => 'error',
                    'message' => 'Failed to delete brochure.',
                ]);
            }
        } else {
            return response()->json([
                'code' => 002,
                'status' => 'error',
                'message' => 'Brochure not found.',
            ]);
        }
    }
}
