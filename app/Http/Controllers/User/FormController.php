<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\User;
use App\Models\System;
use App\Models\Student;
use App\Models\Branch;
use App\Models\Jenjang;
use App\Models\Parents;
use App\Models\Role;
use App\Models\SchoolYear;

class FormController extends Controller
{
    public function __construct()
    {
        $system = System::first();
        view()->share('system', $system);
    }

    public function index()
    {
        if (!session()->has('username')) {
            return redirect()->route('login');
        } else {
            $user = User::where('username', session('username'))->first();
            if (!$user || $user->role_id != 3) {
                return redirect()->route('login');
            }
        }
        $student = Student::where('user_id', (string)Auth::id())->first();
        $parent = Parents::where('student_id', $student->id)->first();
        return view('user.form', [
            'title' => 'Formulir Pendaftaran',
            'student' => $student,
            'parent' => $parent,
        ]);
    }

    public function store(Request $request)
    {
        // Validasi data formulir
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'phone' => 'required|string|max:15',
            // Tambahkan validasi lainnya sesuai kebutuhan
        ]);

        // Simpan data formulir ke database atau lakukan proses lainnya
        // ...

        return redirect()->route('user.form')->with('success', 'Formulir berhasil disimpan!');
    }
    public function show()
    {
        if (!session()->has('username')) {
            return redirect()->route('login');
        } else {
            $user = User::where('username', session('username'))->first();
            if (!$user || $user->role_id != 3) {
                return redirect()->route('login');
            }
        }
        $student = Student::where('user_id', (string)Auth::id())->first();
        $branch = Branch::all();
        $jenjang = Jenjang::all();
        $year = SchoolYear::where('status', 'active')->get();
        $parent = Parents::where('student_id', $student->id)->first();
        return view('user.data', [
            'title' => 'Data Siswa',
            'student' => $student,
            'branches' => $branch,
            'jenjang' => $jenjang,
            'parent' => $parent,
            'years' => $year,
        ]);
    }

    public function update (Request $request)
    {
        $request->validate([
            'nik' => 'required|string|max:20',
            'nama_siswa' => 'required|string|max:255',
            'nama_panggilan' => 'required|string|max:100',
            'tempat_lahir' => 'required|string|max:100',
            'berat_badan' => 'nullable|numeric',
            'lingkar_kepala' => 'nullable|numeric',
            'anak_ke' => 'nullable|integer',
            'sekolah' => 'required|string|max:255',
            'jenjang' => 'required|string|max:255',
            'asal_sekolah' => 'nullable|string|max:255',
            'agama' => 'required|string|max:50',
            'tanggal_lahir' => 'required|date',
            'tinggi_badan' => 'nullable|numeric',
            'status_anak' => 'nullable|string|max:50',
            'alamat' => 'required|string|max:255',
            'bahasa_pengantar' => 'required|string|max:255',
            'tinggal_dengan' => 'nullable|string|max:100',
            'email' => 'required|email|max:255',
            'absenschool' => 'nullable|string|max:50',
            'terapi' => 'nullable|string|max:50',
            'jarak_sekolah' => 'nullable|numeric',
            'no_hp' => 'required|string|max:20',
            'ayah' => 'required|string|max:255',
            'ibu' => 'required|string|max:255',
            'tempat_lahir_ayah' => 'nullable|string|max:100',
            'tanggal_lahir_ayah' => 'nullable|date',
            'tempat_lahir_ibu' => 'nullable|string|max:100',
            'tanggal_lahir_ibu' => 'nullable|date',
            'pekerjaan_ayah' => 'nullable|string|max:100',
            'pekerjaan_ibu' => 'nullable|string|max:100',
            'alamat_ortu' => 'nullable|string|max:255',
            'penghasilan_ayah' => 'nullable|numeric',
            'penghasilan_ibu' => 'nullable|numeric',
            'keterangan_ayah' => 'nullable|string|max:255',
            'keterangan_ibu' => 'nullable|string|max:255',
        ]);

        $student = Student::where('id', session('student_id'))->first();
        if (!$student) {
            return response()->json(['error' => 'Data siswa tidak ditemukan.'], 404);
        }

        if($request->hasFile('foto_kartu_keluarga')){
            $file = $request->file('foto_kartu_keluarga');
            $destinationPath = public_path('/uploads/kk/');
            $file->move($destinationPath, $file->getClientOriginalName());
            $student->kartu_keluarga = $file->getClientOriginalName();
        }else{
            $student->kartu_keluarga = $student->kartu_keluarga;
        }
        
        $student->nik = $request->nik;
        $student->nama_siswa = $request->nama_siswa;
        $student->nama_panggilan = $request->nama_panggilan;
        $student->gender = $request->gender;
        $student->tempat_lahir = $request->tempat_lahir;
        $student->berat_badan = $request->berat_badan;
        $student->lingkar_kepala = $request->lingkar_kepala;
        $student->anak_ke = $request->anak_ke;
        $student->sekolah = $request->sekolah;
        $student->jenjang_id = $request->jenjang;
        $student->asal_sekolah = $request->asal_sekolah;
        $student->agama = $request->agama;
        $student->tanggal_lahir = $request->tanggal_lahir;
        $student->tinggi_badan = $request->tinggi_badan;
        $student->status_anak = $request->status_anak;
        $student->jmlh_kandung = $request->saudara_kandung;
        $student->jmlh_tiri = $request->saudara_tiri;
        $student->jmlh_angkat = $request->saudara_angkat;
        $student->adik_kandung = $request->adik_kandung;
        $student->adik_tiri = $request->adik_tiri;
        $student->adik_angkat = $request->adik_angkat;
        $student->kakak_kandung = $request->kakak_kandung;
        $student->kakak_tiri = $request->kakak_tiri;
        $student->kakak_angkat = $request->kakak_angkat;
        $student->alamat = $request->alamat;
        $student->bahasa_harian = $request->bahasa_pengantar;
        $student->live_with = $request->tinggal_dengan;
        $student->email = $request->email;
        $student->absenschool = $request->absenschool;
        $student->absenschooldesc = $request->absenschooldesc;
        $student->terapi = $request->terapi;
        $student->terapidesc = $request->terapidesc;
        $student->bahasa_lain = $request->bahasa_lain;
        $student->jarak = $request->jarak_sekolah;
        $student->no_hp = $request->no_hp;
        $simpansiswa = $student->save();


        if($simpansiswa){
            $parent = Parents::where('student_id', $student->id)->first();
            if (!$parent) {
                $parent = new Parents();
                $parent->student_id = $student->id;
            }

            if($request->hasFile('ktp_ayah')){
                $file = $request->file('ktp_ayah');
                $destinationPath = public_path('/uploads/ktpp/');
                $file->move($destinationPath, $file->getClientOriginalName());
                $parent->ktp_ayah = $file->getClientOriginalName();
            }else{
                $parent->ktp_ayah = $parent->ktp_ayah;
            }

            if($request->hasFile('ktp_ibu')){
                $file = $request->file('ktp_ibu');
                $destinationPath = public_path('/uploads/ktpi/');
                $file->move($destinationPath, $file->getClientOriginalName());
                $parent->ktp_ibu = $file->getClientOriginalName();
            }else{
                $parent->ktp_ibu = $parent->ktp_ibu;
            }

            $parent->fill([
                'father_name' => $request->ayah,
                'mother_name' => $request->ibu,
                'tmptlahir_ayah' => $request->tempat_lahir_ayah,
                'tgllahir_ayah' => $request->tanggal_lahir_ayah,
                'tmptlahir_ibu' => $request->tempat_lahir_ibu,
                'tgllahir_ibu' => $request->tanggal_lahir_ibu,
                'pekerjaan_ayah' => $request->pekerjaan_ayah,
                'pekerjaan_ibu' => $request->pekerjaan_ibu,
                'alamat' => $request->alamat_ortu,
                'penghasilan_ayah' => $request->penghasilan_ayah,
                'penghasilan_ibu' => $request->penghasilan_ibu,
                'ket_ayah' => $request->keterangan_ayah,
                'ket_ibu' => $request->keterangan_ibu,
                'nama_wali' => $request->nama_wali,
                'tmptlahir_wali' => $request->tmptlahir_wali,
                'tgllahir_wali' => $request->tgllahir_wali,
                'gender_wali' => $request->gender_wali,
                'agama_wali' => $request->agama_wali,
                'pekerjaan_wali' => $request->pekerjaan_wali,
                'alamat_wali' => $request->alamat_wali,
                'penghasilan_wali' => $request->penghasilan_wali,
            ]);

            $simpanparent = $parent->save();
            if ($simpansiswa && $simpanparent) {
                return response()->json([
                    'code' => '001',
                    'status' => 'success',
                    'message' => 'Data berhasil diperbarui.',
                ]);
            } else {
                return response()->json([
                    'code' => '002',
                    'status' => 'error',
                    'message' => 'Gagal memperbarui data.',
                ], 500);
            }
        }
    }

    public function tampil()
    {
        if (!session()->has('username')) {
            return redirect()->route('login');
        } else {
            $user = User::where('username', session('username'))->first();
            if (!$user || $user->role_id != 3) {
                return redirect()->route('login');
            }
        }
        $student = Student::where('user_id', (string)Auth::id())->first();
        $parent = Parents::where('student_id', $student->id)->first();
        return view('user.tampil', [
            'title' => 'Tampilan Data Siswa',
            'student' => $student,
            'parent' => $parent,
        ]);
    }
}
