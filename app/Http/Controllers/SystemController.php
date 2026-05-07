<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\System;

class SystemController extends Controller
{
    public function __construct()
    {
        $system = System::first();
        view()->share('system', $system); // Membagikan data 'system' ke seluruh view
    }

    public function index()
    {
        return view('setting')->with(['system' => System::first()]);
    }

    public function update(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'title' => 'required|string|max:255',
            'title_id' => 'required|string|max:255',
            'description' => 'required|string|max:255',
            'description_id' => 'required|string|max:255',
        ]);

        $system = System::first();
        if (!$system) {
            $system = new System();
        }

        $system->name = $request->input('name');
        $system->title = $request->input('title');
        $system->title_id = $request->input('title_id');
        $system->description = $request->input('description');
        $system->description_id = $request->input('description_id');
        if ($system->save()) {
            return response()->json([
                'code' => 01,
                'status' => 'success',
                'message' => 'System settings updated successfully.',
            ]);
        } else {
            return response()->json([
                'code' => 02,
                'status' => 'error',
                'message' => 'Failed to update system settings.',
            ], 500);
        }
    }

    public function data()
    {
        $system = System::first();
        return response()->json([
            'code' => 01,
            'status' => 'success',
            'data' => $system,
        ]);
    }

    public function upload(Request $request)
    {
        $request->validate([
            'photo' => 'required|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        $system = System::first();
        if ($request->hasFile('photo')) {
            $file = $request->file('photo');
            $filename = time() . '.' . $file->getClientOriginalExtension();
            $imagePath = public_path('icon');
            if (!file_exists($imagePath)) {
                mkdir($imagePath, 0777, true);
            }
            $file->move($imagePath, $filename);

            $system->photo = $filename;
            if ($system->save()) {
                return response()->json([
                    'code' => 01,
                    'status' => 'success',
                    'message' => 'Photo uploaded successfully.',
                ]);
            } else {
                return response()->json([
                    'code' => 02,
                    'status' => 'error',
                    'message' => 'Failed to upload photo.',
                ], 500);
            }
        }
    }
}
