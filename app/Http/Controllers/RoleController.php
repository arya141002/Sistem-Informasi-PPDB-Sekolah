<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Brochure;
use App\Models\Branch;
use App\Models\System;
use App\Models\User;
use App\Models\Role;

class RoleController extends Controller
{
    public function __construct()
    {
        $system = System::first();
        view()->share('system', $system);
    }
    public function index()
    {
        return view('role');
    }

    public function data()
    {
        $roles = Role::all();
        return response()->json([
            'code' => 001,
            'status' => 'success',
            'data' => $roles,
        ]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'required|string|max:255',
        ]);
        $role = new Role();
        $role->name = $request->name;
        $role->description = $request->description;
        if ($role->save()) {
            return response()->json([
                'code' => 001,
                'status' => 'success',
                'message' => 'Role created successfully',
            ]);
        } else {
            return response()->json([
                'code' => 002,
                'status' => 'error',
                'message' => 'Failed to create role',
            ]);
        }
    }

    public function edit($id)
    {
        $role = Role::find($id);
        if ($role) {
            return response()->json([
                'code' => 001,
                'status' => 'success',
                'data' => $role,
            ]);
        } else {
            return response()->json([
                'code' => 002,
                'status' => 'error',
                'message' => 'Role not found',
            ]);
        }
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'required|string|max:255',
        ]);
        $role = Role::find($id);
        if ($role) {
            $role->name = $request->name;
            $role->description = $request->description;
            if ($role->save()) {
                return response()->json([
                    'code' => 001,
                    'status' => 'success',
                    'message' => 'Role updated successfully',
                ]);
            } else {
                return response()->json([
                    'code' => 002,
                    'status' => 'error',
                    'message' => 'Failed to update role',
                ]);
            }
        } else {
            return response()->json([
                'code' => 002,
                'status' => 'error',
                'message' => 'Role not found',
            ]);
        }
    }
    
    public function destroy($id)
    {
        $role = Role::find($id);
        if ($role) {
            if ($role->delete()) {
                return response()->json([
                    'code' => 001,
                    'status' => 'success',
                    'message' => 'Role deleted successfully',
                ]);
            } else {
                return response()->json([
                    'code' => 002,
                    'status' => 'error',
                    'message' => 'Failed to delete role',
                ]);
            }
        } else {
            return response()->json([
                'code' => 002,
                'status' => 'error',
                'message' => 'Role not found',
            ]);
        }
    }
}
