<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\System;
use App\Models\Flow;
use App\Models\Student;
use Dompdf\Dompdf;
use Dompdf\Options;


class AdmissionController extends Controller
{
    public function __construct()
    {
        $system = System::first();
        view()->share('system', $system);
    }

    public function index()
    {
        return view('admission', [
            'title' => 'Admission',
            'active' => 'admission',
        ])->with('success', session('success'))->with('error', session('error'));
    }

    public function data(){
        $flow = Flow::all();
        return response()->json([
            'code' => 001,
            'status' => 'success',
            'data' => $flow,
        ]);

    }

    public function viewPdf($id)
    {
        $student = Student::with('jenjang', 'branch')
            ->leftJoin('parent', 'student.id', '=', 'parent.student_id')
            ->leftJoin('branchs', 'student.sekolah', '=', 'branchs.id')
            ->leftJoin('jenjang_pendidikan', 'student.jenjang_id', '=', 'jenjang_pendidikan.id')
            ->leftJoin('school_years', 'student.tahun_ajaran', '=', 'school_years.id')
            ->where('student.id', $id)
            ->first();

       
        $imagepath = public_path('assets2/images/CIS_Branding_Logo.png');
        // Buat instance Dompdf
        $dompdf = new Dompdf($options);

        // Render HTML ke PDF
        $html = view('formulir', compact('student', 'imagepath'))->render();
        $dompdf->loadHtml($html);
        $dompdf->setPaper([0, 0, 595.28, 935.43], 'portrait'); // ukuran F4
        $dompdf->render();

        // Tampilkan di browser
        return $dompdf->stream($student->nama_siswa . '-formulir.pdf');
    }

    public function viewPengantar($id)
    {
        $student = Student::leftJoin('parent', 'student.id', '=', 'parent.student_id')
            ->leftJoin('branchs', 'student.sekolah', '=', 'branchs.id')
            ->leftJoin('jenjang_pendidikan', 'student.jenjang_id', '=', 'jenjang_pendidikan.id')
            ->leftJoin('school_years', 'student.tahun_ajaran', '=', 'school_years.id')
            ->where('student.id', $id)
            ->first();

        $pdf = \PDF::loadView('pengantar', compact('student'));
        return $pdf->download($student->nama_siswa.'-pengantar.pdf');
    }

    public function viewPernyataan($id)
    {
        $student = Student::leftJoin('parent', 'student.id', '=', 'parent.student_id')
            ->leftJoin('branchs', 'student.sekolah', '=', 'branchs.id')
            ->leftJoin('jenjang_pendidikan', 'student.jenjang_id', '=', 'jenjang_pendidikan.id')
            ->leftJoin('school_years', 'student.tahun_ajaran', '=', 'school_years.id')
            ->where('student.id', $id)
            ->first();

        $pdf = \PDF::loadView('pernyataan', compact('student'));
        return $pdf->stream($student->nama_siswa.'-pernyataan.pdf');
    }

    public function viewKesehatan($id){
        $student = Student::leftJoin('parent', 'student.id', '=', 'parent.student_id')
            ->leftJoin('branchs', 'student.sekolah', '=', 'branchs.id')
            ->leftJoin('kesehatan', 'student.id', '=', 'kesehatan.student_id')
            ->where('student.id', $id)
            ->first();
        $pdf = \PDF::loadView('kesehatan', compact('student'));
        return $pdf->stream($student->nama_siswa.'-kesehatan.pdf');
    }
}
