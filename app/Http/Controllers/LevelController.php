<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\System;
use App\Models\Jenjang;
class LevelController extends Controller
{
    //
    public function __construct()
    {
        $system = System::first();
        view()->share('system', $system);
    }

    public function index()
    {
        return view('level', [
            'title' => 'Level',
            'levels' => Jenjang::all(),
        ]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'jenjang' => 'required',
        ]);
        $kode = substr(time(), -5);
        $level = new Jenjang();
        $level->nama = $request->jenjang;
        $level->kode = $kode;
        if ($level->save()) {
            return response()->json([
                'code' => 001,
                'status' => 'success',
                'message' => 'Level created successfully.',
            ]);
        } else {
            return response()->json([
                'code' => 002,
                'status' => 'error',
                'message' => 'Failed to create level.',
            ]);
        }
    }

    public function edit($id)
    {
        $level = Jenjang::findOrFail($id);
        return response()->json([
            'code' => 001,
            'status' => 'success',
            'data' => $level,
        ]);
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'jenjangedit' => 'required',
        ]);
        $level = Jenjang::findOrFail($id);
        $level->nama = $request->jenjangedit;
        if ($level->save()) {
            return response()->json([
                'code' => 001,
                'status' => 'success',
                'message' => 'Level updated successfully.',
            ]);
        } else {
            return response()->json([
                'code' => 002,
                'status' => 'error',
                'message' => 'Failed to update level.',
            ]);
        }
    }

    public function destroy($id)
    {
        $level = Jenjang::findOrFail($id);
        if ($level->delete()) {
            return response()->json([
                'code' => 001,
                'status' => 'success',
                'message' => 'Level deleted successfully.',
            ]);
        } else {
            return response()->json([
                'code' => 002,
                'status' => 'error',
                'message' => 'Failed to delete level.',
            ]);
        }
    }

    public function data()
    {
        $levels = Jenjang::all();
        return response()->json([
            'code' => 001,
            'status' => 'success',
            'data' => $levels,
        ]);
    }
}
