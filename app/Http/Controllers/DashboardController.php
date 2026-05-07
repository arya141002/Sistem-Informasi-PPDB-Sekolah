<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\System;
use App\Models\Branch;
use App\Models\Student;
use App\Models\User;
use App\Models\Visitor;

class DashboardController extends Controller
{
    public function __construct()
    {
        $system = System::first();
        view()->share('system', $system); // Membagikan data 'system' ke seluruh view
    }

    public function index()
    {
        $student = Student::count();
        $User = User::count();
        $Visit = Visitor::whereMonth('visit_time', now()->month)
            ->whereYear('visit_time', now()->year)
            ->where('url', url('/'))
            ->count();
        return view('dashboard', ['Branch' => Branch::count(), 'Student' => $student, 'User' => $User, 'Visit' => $Visit]);
    }

    public function indexadmin(){
        $user = User::where('id', session('user_id'))->first();
        $student = Student::where('sekolah', $user->branch_id)->count();
        $Visit = Visitor::whereMonth('visit_time', now()->month)
            ->whereYear('visit_time', now()->year)
            ->where('url', url('/'))
            ->count();
        return view('admin/dashboard', ['Student' => $student, 'Visit' => $Visit]);
    }       
}
