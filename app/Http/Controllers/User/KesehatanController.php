<?php

namespace App\Http\Controllers\User;
use App\Http\Controllers\Controller;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\System;
use App\Models\Branch;
use App\Models\Student;
use App\Models\Kesehatan;

class KesehatanController extends Controller
{
    public function __construct()
    {
        $system = System::first();
        view()->share('system', $system);
    }

    public function index()
    {
        $student = Student::where('user_id', (string)Auth::id())->first();
        $health = Kesehatan::where('student_id', $student->id)->first();
        return view('user/health', [
            'health' => $health,
        ]);
    }

    public function show()
    {
        $student = Student::where('user_id', (string)Auth::id())->first();
        $health = Kesehatan::where('student_id', $student->id)->first();
        return view('user/formhealth', [
            'health' => $health,
        ]);
    }

    public function tampil()
    {
        $student = Student::where('user_id', (string)Auth::id())->first();
        $health = Kesehatan::where('student_id', $student->id)->first();
        return view('user/datahealth', [
            'health' => $health,
        ]);
    }

    public function update(Request $request)
    {
        $request->validate([
            'nama_darurat' => 'required|string|max:255',
            'no_telp_darurat' => 'required|string|max:255',
            'dokter1' => 'nullable|string|max:255',
            'rumah_sakit1' => 'nullable|string|max:255',
            'bcg' => 'nullable|in:ya,tidak',
            'hepatitis_a' => 'required|in:ya,tidak',
            'hepatitis_b' => 'required|in:ya,tidak',
            'mmr' => 'required|in:ya,tidak',
            'dpt' => 'required|in:ya,tidak',
            'influenza' => 'required|in:ya,tidak',
            'polio' => 'required|in:ya,tidak',
            'campak' => 'required|in:ya,tidak',
            'lainnya' => 'nullable|string|max:255',
            'alergi_makanan' => 'required|in:ya,tidak',
            'alergi_obat' => 'required|in:ya,tidak',
            'alergi_lain' => 'required|in:ya,tidak',
            'alergidesc' => 'nullable|string|max:255',
            'golongan_darah' => 'required|string|max:255',
            'kacamata' => 'required|in:ya,tidak',
            'rightEyeglasses' => 'nullable|string|max:255',
            'leftEyeglasses' => 'nullable|string|max:255',
            'alat_dengar' => 'required|in:ya,tidak',
            'rightHearing' => 'nullable|string|max:255',
            'leftHearing' => 'nullable|string|max:255',
            'konsumsi_obat' => 'required|in:ya,tidak',
            'konsumsiobat_desc' => 'nullable|string|max:255',
            'penyakit_kehamilan' => 'required|in:ya,tidak',
            'penyakit_kehamilan_desc' => 'nullable|string|max:255',
            'usiakehamilan' => 'required|string|max:255',
            'prosespersalinan' => 'required|string|max:255',
            'beratlahir' => 'required|string|max:255',
            'panjanglahir' => 'required|string|max:255',
            'student_medicine' => 'required|in:ya,tidak',
            'student_medicinedesc' => 'nullable|string|max:255',
            'surgery' => 'required|in:ya,tidak',
            'operasidesc' => 'nullable|string|max:255',
            'hospitalized' => 'required|in:ya,tidak',
            'rawatrumahsakitdesc' => 'nullable|string|max:255',
            'previous_disease' => 'required|in:ya,tidak',
            'penyakitanandadesc' => 'nullable|string|max:255',
            'penyakitkeluarga' => 'nullable|string|max:255',
        ]);

        $health = Kesehatan::where('student_id', session('student_id'))->first();
        if (!$health) {
            $health = new Kesehatan();
            $health->student_id = session('student_id');
        }
        $health->emergencyname = $request->nama_darurat;
        $health->emergencyphone = $request->no_telp_darurat;
        $health->dokter = $request->dokter1;
        $health->rumahsakit = $request->rumah_sakit1;
        $health->emergencyname1 = $request->nama_darurat2;
        $health->emergencyphone1 = $request->no_telp_darurat2;
        $health->dokter1 = $request->dokter2;
        $health->rumahsakit1 = $request->rumah_sakit2;
        $health->bcg = $request->bcg;
        $health->hepatitisA = $request->hepatitis_a;
        $health->hepatitisB = $request->hepatitis_b;
        $health->mmr = $request->mmr;
        $health->dtp = $request->dpt;
        $health->influenza = $request->influenza;
        $health->polio = $request->polio;
        $health->campak = $request->campak;
        $health->imunisasi_lain = $request->lainnya;
        $health->food_allergy = $request->alergi_makanan;
        $health->medicine_allergy = $request->alergi_obat;
        $health->other_allergy = $request->alergi_lain;
        $health->alergidesc = $request->alergidesc;
        $health->golongan_darah = $request->golongan_darah;
        $health->kacamata = $request->kacamata;
        $health->rightEyeglasses = $request->rightEyeglasses;
        $health->leftEyeglasses = $request->leftEyeglasses;
        $health->hearing = $request->alat_dengar;
        $health->rightHearing = $request->rightHearing;
        $health->leftHearing = $request->leftHearing;
        $health->pregnanMedicine = $request->konsumsi_obat;
        $health->konsumsiobatdesc = $request->konsumsiobat_desc;
        $health->pregnanDisease = $request->penyakit_kehamilan;
        $health->penyakitkehamilandesc = $request->penyakit_kehamilan_desc;
        $health->usiakehamilan = $request->usiakehamilan;
        $health->prosespersalinan = $request->prosespersalinan;
        $health->beratlahir = $request->beratlahir;
        $health->panjanglahir = $request->panjanglahir;
        $health->studentMedicine = $request->student_medicine;
        $health->student_medicinedesc = $request->student_medicinedesc;
        $health->surgery = $request->surgery;
        $health->operasidesc = $request->operasidesc;
        $health->hospitalized = $request->hospitalized;
        $health->rawat_inapdesc = $request->rawatrumahsakitdesc;
        $health->previousDisease = $request->previous_disease;
        $health->penyakitanandadesc = $request->penyakitanandadesc;
        $health->penyakitkeluarga = $request->penyakitkeluarga;
        if ($health->save()) {
            return response()->json([
                'code' => '001',
                'status' => 'success',
                'message' => 'Data kesehatan berhasil diperbarui',
            ]);
        } else {
            return response()->json([
                'code' => '002',
                'status' => 'error',
                'message' => 'Data kesehatan gagal diperbarui',
            ]);
        }

    }
}
