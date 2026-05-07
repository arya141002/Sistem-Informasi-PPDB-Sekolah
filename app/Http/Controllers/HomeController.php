<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\System;
use App\Models\Faqs;


class HomeController extends Controller
{
    //
    public function index()
    {
        $sistem = System::first();
        return view('home', compact('sistem'));
    }

    public function about()
    {
        return view('about');
    }
    public function contact()
    {
        return view('contact');
    }
    public function admission()
    {
        return view('admission');
    }
    public function requirements()
    {
        return view('requirements');
    }
    public function scheduleRegistration()
    {
        return view('schedule_registration');
    }
    public function requirement()
    {
        return view('syarat');
    }

    public function contactUs()
    {
        $faqs = Faqs::all();
        return view('contact', compact('faqs'));
    }
}
