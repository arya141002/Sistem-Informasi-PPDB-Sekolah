<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\User;
use App\Models\System;
use App\Models\Student;
use App\Models\Parents;
use App\Models\Kesehatan;
use App\Models\Branch;
use App\Models\Jenjang;

class HomesController extends Controller
{
    public function __construct()
    {
        $system = System::first();
        view()->share('system', $system);
    }
    public function index()
    {
        if (!session()->has('student_id')) {
            return redirect()->route('login');
        }
        $student = Student::with('branch', 'school_year', 'jenjang')->where('id', session('student_id'))->first();
        $parent = Parents::where('student_id', $student->id)->first();
        $kesehatan = Kesehatan::where('student_id', $student->id)->first();
        $branches = Branch::all();
        $jenjangs = Jenjang::all();
        return view('user.home', [
            'title' => 'Home',
            'student' => $student,
            'parent' => $parent,
            'kesehatan' => $kesehatan,
            'branches' => $branches,
            'jenjangs' => $jenjangs,
        ]);
    }
}
