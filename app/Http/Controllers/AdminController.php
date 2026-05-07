<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\System;
use App\Models\Branch;
use App\Models\Brochure;
use App\Models\Admin;
use App\Models\User;
use App\Models\Role;

class AdminController extends Controller
{
    public function __construct()
    {
        $system = System::first();
        view()->share('system', $system); // Membagikan data 'system' ke seluruh view
    }

    public function index()
    {
        return view('admin', [
            'title' => 'Admin',
            'active' => 'admin',
            'system' => System::first(),
            'branches' => Branch::all(),
            'brochures' => Brochure::all(),
            'admins' => Admin::all(),
            'users' => User::all(),
            'roles' => Role::all(),
        ])->with('success', session('success'))->with('error', session('error'));
    }

    public function data()
    {
        $admins = Admin::with(['branch', 'role'])->get();
        return response()->json([
            'code' => 001,
            'status' => 'success',
            'data' => $admins,
        ]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'username' => 'required|string|max:255',
            'email' => 'required|string|email|max:255',
            'password' => 'required|string|min:8|confirmed',
            'branch' => 'required|exists:branchs,id',
            'role_id' => 'required|exists:roles,id',
            'address' => 'nullable|string|max:255',
            'phone' => 'nullable|string|max:15',
        ]);

        $id = $this->generateUniqueId();

        try {
            $admin = User::create([
                'id' => $id,
                'name' => $request->name,
                'username' => $request->username,
                'email' => $request->email,
                'password' => bcrypt($request->password),
                'branch_id' => $request->branch,
                'role_id' => $request->role_id,
                'address' => $request->address,
                'phone' => $request->phone,
            ]);

            return response()->json([
            'code' => 001,
            'status' => 'success',
            'message' => 'Admin created successfully',
            'data' => $admin,
            ]);
        } catch (\Exception $e) {
            return response()->json([
            'code' => 002,
            'status' => 'error',
            'message' => 'Failed to create admin',
            'error' => $e->getMessage(),
            ]);
        }
    }

    public function edit($id)
    {
        $admin = Admin::findOrFail($id);
        return response()->json([
            'code' => 001,
            'status' => 'success',
            'data' => $admin,
        ]);
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:admins,email,' . $id,
            'branch' => 'required|exists:branchs,id',
            'role' => 'required|exists:roles,id',
            'address' => 'nullable|string|max:255',
            'phone' => 'nullable|string|max:15',
        ]);

        try {
            $admin = Admin::findOrFail($id);
            $admin->name = $request->name;
            $admin->email = $request->email;
            $admin->branch_id = $request->branch;
            $admin->role_id = $request->role;
            $admin->address = $request->address;
            $admin->phone = $request->phone;
            $admin->save();

            return response()->json([
                'code' => 001,
                'status' => 'success',
                'message' => 'Admin updated successfully',
                'data' => $admin,
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'code' => 002,
                'status' => 'error',
                'message' => 'Failed to update admin',
                'error' => $e->getMessage(),
            ]);
        }
    }
    
    public function destroy($id)
    {
        try {
            $admin = Admin::findOrFail($id);
            $admin->delete();

            return response()->json([
                'code' => 001,
                'status' => 'success',
                'message' => 'Admin deleted successfully',
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'code' => 002,
                'status' => 'error',
                'message' => 'Failed to delete admin',
                'error' => $e->getMessage(),
            ]);
        }
    }
    public function changePassword(Request $request)
    {
        $request->validate([
            'current_password' => 'required|string',
            'new_password' => 'required|string|min:8|confirmed',
        ]);

        $admin = Admin::findOrFail(auth()->user()->id);

        if (!password_verify($request->current_password, $admin->password)) {
            return response()->json([
                'code' => 002,
                'status' => 'error',
                'message' => 'Current password is incorrect',
            ]);
        }

        $admin->password = bcrypt($request->new_password);
        $admin->save();

        return response()->json([
            'code' => 001,
            'status' => 'success',
            'message' => 'Password changed successfully',
        ]);
    }
    public function resetPassword(Request $request, $id)
    {
        $request->validate([
            'password' => 'required|string|min:8|confirmed',
        ]);

        try {
            $admin = Admin::findOrFail($id);
            $admin->password = bcrypt($request->password);
            $admin->save();

            return response()->json([
                'code' => 001,
                'status' => 'success',
                'message' => 'Password reset successfully',
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'code' => 002,
                'status' => 'error',
                'message' => 'Failed to reset password',
                'error' => $e->getMessage(),
            ]);
        }
    }
    public function delete(Request $request, $id)
    {
        try {
            $admin = Admin::findOrFail($id);
            $admin->delete();

            return response()->json([
                'code' => 001,
                'status' => 'success',
                'message' => 'Admin deleted successfully',
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'code' => 002,
                'status' => 'error',
                'message' => 'Failed to delete admin',
                'error' => $e->getMessage(),
            ]);
        }
    }

    /**
     * Generate a unique 10-digit ID
     */
    private function generateUniqueId()
    {
        do {
            // Generate a random 10-digit number
            $id = mt_rand(1000000000, 9999999999);
            
            // Check if ID already exists in User table
            $exists = User::where('id', $id)->exists();
        } while ($exists);
        
        return $id;
    }


    /**
     * Send test email
     */

    public function sendTestEmail()
    {
        try {
            $toEmail = 'aryahandy18@gmail.com';
            $subject = 'Test Email from ' . config('app.name');
            $message = 'This is a test email to verify email configuration.';
            
            // Test data
            $testData = [
                'name' => 'John Doe',
                'email' => $toEmail,
                'subject' => $subject,
                'message' => $message,
                'sent_at' => now()->format('Y-m-d H:i:s'),
                'system_name' => config('app.name'),
            ];


            \Mail::raw($message, function($mail) use ($toEmail, $subject) {
                $mail->to($toEmail)
                     ->subject($subject);
            });

            return response()->json([
                'code' => 001,
                'status' => 'success',
                'message' => 'Test email sent successfully to ' . $toEmail,
                'data' => $testData,
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'code' => 002,
                'status' => 'error',
                'message' => 'Failed to send test email',
                'error' => $e->getMessage(),
            ]);
        }
    }

    /**
     * Send notification email to admin
     */
    public function sendNotificationEmail(Request $request)
    {
        $request->validate([
            'admin_id' => 'required|exists:admins,id',
            'subject' => 'required|string|max:255',
            'message' => 'required|string',
        ]);

        try {
            $admin = Admin::with('branch')->findOrFail($request->admin_id);
            
            $emailData = [
                'admin_name' => $admin->name,
                'subject' => $request->subject,
                'message' => $request->message,
                'branch_name' => $admin->branch->name ?? 'N/A',
                'sent_at' => now()->format('Y-m-d H:i:s'),
                'system_name' => config('app.name'),
            ];

            \Mail::send('emails.notification', $emailData, function($mail) use ($admin, $request) {
                $mail->to($admin->email, $admin->name)
                     ->subject($request->subject);
            });

            return response()->json([
                'code' => 001,
                'status' => 'success',
                'message' => 'Notification email sent successfully to ' . $admin->name,
                'data' => $emailData,
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'code' => 002,
                'status' => 'error',
                'message' => 'Failed to send notification email',
                'error' => $e->getMessage(),
            ]);
        }
    }
}
