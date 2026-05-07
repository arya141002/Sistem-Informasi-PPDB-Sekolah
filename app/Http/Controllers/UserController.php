<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\System;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;
use App\Models\Role;
use App\Models\Branch;
use App\Models\Student;
use App\Models\Jenjang;
use App\Models\SchoolYear;
use App\Models\Parents;

class UserController extends Controller
{

    public function __construct()
    {
        $system = System::first();
        view()->share('system', $system);
        if (session()->has('username')) {
            $user = User::where('username', session('username'))->first();
            if ($user) {
                view()->share('role_id', $user->role_id);
            }
        }
    }

    // Fungsi untuk autentikasi pengguna
    public function auth()
    {
        // Cek apakah sudah login
        if (session()->has('username')) {
            $user = User::where('username', session('username'))->first();
            if ($user) {
                $role_id = $user->role_id;
                if ($role_id == 1) {
                    return redirect()->route('dashboard');
                } elseif ($role_id == 2) {
                    return redirect()->route('admin.dashboard');
                }
            }
        } else{
            $student = Student::where('kode_regist', session('kode_regist'))->first();
            if ($student) {
                return redirect()->route('user.home');
            } 
        }

        // Kalau belum login, tampilkan form sesuai route
        switch (Route::currentRouteName()) {
            case 'login.student':
                return view('login_student');
            case 'login':
                return view('login');
            default:
                abort(404);
        }
    }

    public function index()
    {
        return view('user', [
            'title' => 'User Management',
            'user' => User::all(),
            'roles' => Role::all(),
            'branches' => Branch::all(),
        ]);
    }

    public function data()
    {
        $users = User::with(['role', 'branch'])
            ->select('id', 'name', 'username', 'email', 'phone', 'role_id', 'branch_id')
            ->get();
        return response()->json([
            'success' => true,
            'data' => $users,
        ]);
    }

    public function login(Request $request)
    {
        $request->validate([
            'username' => 'required',
            'password' => 'required',
        ]);

        $credentials = [
            'username' => $request->username,
            'password' => $request->password,
        ];

        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();
            $user = Auth::user();
            session([
                'user_id' => $user->id,
                'username' => $user->username,
            ]);

            // Cek role_id dan tentukan redirect_url
            $redirectUrl = '';
            if ($user->role_id == 3) {
                $redirectUrl = route('user.home');
            } elseif ($user->role_id == 2) {
                $redirectUrl = route('admin.dashboard');
            } elseif ($user->role_id == 1) {
                $redirectUrl = route('dashboard');
            }

            return response()->json([
                'success' => true,
                'message' => 'Login successful',
                'user' => $user,
                "redirect_url" => $redirectUrl
            ], 200);
        }

        return response()->json([
            'success' => false,
            'message' => 'Invalid credentials',
        ], 401);
    }

    public function login_student(Request $request)
    {
        $request->validate([
            'kode' => 'required|string|max:255',
        ]);

        $student = Student::where('kode_regist', $request->kode)->first();
        // var_dump($student);

        if ($student) {
            // Simpan informasi siswa ke session
            session([
                'student_id' => $student->id,
                'kode_regist' => $student->kode_regist,
                'nama_siswa' => $student->nama_siswa,
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Login successful',
                'student' => $student,
                'redirect_url' => route('user.home')
            ], 200);
        } else {
            return response()->json([
                'success' => false,
                'message' => 'Registration code not registered'
            ]);
        }
    }

    // Fungsi untuk pendaftaran pengguna baru
    public function register()
    {
        if (session()->has('username')) {
            $user = User::where('username', session('username'))->first();
            if ($user) {
                $role_id = $user->role_id;
                if ($role_id == 1) {
                    return redirect()->route('dashboard');
                } elseif ($role_id == 2) {
                    return redirect()->route('admin.dashboard');
                } elseif ($role_id == 3) {
                    return redirect()->route('user.home');
                }
            }
        }
        $school_year = SchoolYear::all();
        $jenjang = Jenjang::all();
        $branches = Branch::all();
        return view('registrasi', compact('branches', 'jenjang', 'school_year'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama' => 'required|string|max:255',
            'nama_panggilan' => 'required|string|max:255',
            'jns_kelamin' => 'required|string|max:10',
            'tmpt_lahir' => 'required|string|max:255',
            'tgl_lahir' => 'required|date',
            'agama' => 'required|string|max:50',
            'alamat' => 'required|string|max:255',
            'email' => 'nullable|email',
            'telepon' => 'nullable|string|max:20',
        ]);

        $random = strtoupper(substr(str_shuffle("ABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789"), 0, 6));
        $kode_regist = 'CIS-' . $random;
        $student_id = round(microtime(true) * 1000);

        $save = Student::create([
            'id' => $student_id,
            'kode_regist' => $kode_regist,
            'nama_siswa' => $request->nama,
            'nama_panggilan' => $request->nama_panggilan,
            'gender' => $request->jns_kelamin,
            'tempat_lahir' => $request->tmpt_lahir,
            'tanggal_lahir' => $request->tgl_lahir,
            'agama' => $request->agama,
            'alamat' => $request->alamat,
            'no_hp' => $request->telepon,
            'email' => $request->email,
            'sekolah' => $request->sekolah,
            'tahun_ajaran' => $request->tahun_ajaran,
            'asal_sekolah' => $request->asal_sekolah,
            'jarak' => $request->jarak_sekolah,
            'live_with' => $request->tinggal_dengan,
            'exp_kode' => 'active'
        ]);

        if (!$save) {
            return response()->json([
                'success' => false,
                'message' => 'Registration failed (student not saved)',
            ], 500);
        }

        $parent = Parents::create([
            'student_id' => $student_id,
            'father_name' => $request->nama_ayah,
            'mother_name' => $request->nama_ibu,
            'tmptlahir_ayah' => $request->tempat_lahir_ayah,
            'tmptlahir_ibu' => $request->tempat_lahir_ibu,
            'tgllahir_ayah' => $request->tgl_lahir_ayah,
            'tgllahir_ibu' => $request->tgl_lahir_ibu,
            'pekerjaan_ayah' => $request->pekerjaan_ayah,
            'pekerjaan_ibu' => $request->pekerjaan_ibu,
            'alamat' => $request->alamat,
            'ket_ayah' => $request->ket_ayah,
            'ket_ibu' => $request->ket_ibu,
            'penghasilan_ayah' => $request->penghasilan_ayah,
            'penghasilan_ibu' => $request->penghasilan_ibu,
        ]);

        if (!$parent) {
            return response()->json([
                'success' => false,
                'message' => 'Registration failed (parent not saved)',
            ], 500);
        }

        // Kirim email hanya jika ada email yang valid
        if (!empty($request->email)) {
            try {
                $toEmail = $request->email;
                $subject = 'Pendaftaran ' . config('app.name');


                $baseUrl = config('app.url');

                $message = "**Assalamualaikum Warahmatullahi Wabarakatuh,**\n\n**Halo {$request->nama},**\n\n**Terima kasih telah mendaftar di " . config('app.name') . ". Kami sangat senang menyambut Anda sebagai bagian dari keluarga besar kami.**\n\n**Kode registrasi Anda adalah: \n\n{$kode_regist}**\n\n**Gunakan kode ini untuk melanjutkan proses pendaftaran. Selanjutnya silahkan login melalui website atau klik link ini {$baseUrl}/login/student**\n\n---\n\n**Peace be upon you,**\n\n**Hello {$request->nama},**\n\n**Thank you for registering at " . config('app.name') . ". We are delighted to welcome you as part of our big family.**\n\n**Your registration code is: \n\n{$kode_regist}**\n\n**Use this code to continue the registration process. Next, please log in through the website or click this link. {$baseUrl}/login/student**\n\n**Wassalamualaikum Warahmatullahi Wabarakatuh**\n\n**Best regards,**\n**" . config('app.name') . " Team**";

                \Mail::raw($message, function ($mail) use ($toEmail, $subject) {
                    $mail->to($toEmail)->subject($subject);
                });
            } catch (\Exception $e) {
                // Log error email tanpa menggagalkan pendaftaran
                \Log::error('Email gagal dikirim: ' . $e->getMessage());
            }
        }

        return response()->json([
            'success' => true,
            'message' => 'Registration successful',
            'kode_regist' => $kode_regist,
            'student_id' => $student_id
        ], 201);
    }

    public function edit($id)
    {
        $user = User::find($id);
        if ($user) {
            return response()->json([
                'code' => '001',
                'status' => 'success',
                'data' => $user,
            ]);
        }

        return response()->json([
            'code' => '002',
            'status' => 'error',
            'success' => false,
            'message' => 'User not found',
        ], 404);
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'username' => 'required|string|max:255|unique:users,username,' . $id,
            'email' => 'required|string|email|max:255|unique:users,email,' . $id,
            'phone' => 'required|string|max:15',
            'role_id' => 'required|integer',
        ]);

        $user = User::find($id);
        if ($user) {
            $user->update($request->all());
            return response()->json([
                'code' => '001',
                'status' => 'success',
                'message' => 'User updated successfully',
            ]);
        }

        return response()->json([
            'code' => '002',
            'status' => 'error',
            'message' => 'User not found',
        ]);
    }

    public function destroy($id)
    {
        $user = User::find($id);
        if ($user) {
            $user->delete();
            return response()->json([
                'code' => '001',
                'status' => 'success',
                'message' => 'User deleted successfully',
            ]);
        }

        return response()->json([
            'code' => '002',
            'status' => 'error',
            'message' => 'User not found',
        ], 404);
    }

    function resetPassword(Request $request)
    {
        $request->validate([
            'password' => 'required|string|min:8|confirmed',
        ]);

        $user = Auth::user();
        if ($user) {
            $user->password = Hash::make($request->password);
            $user->save();

            return response()->json([
                'code' => '001',
                'status' => 'success',
                'message' => 'Password reset successfully',
            ], 200);
        }

        return response()->json([
            'code' => '002',
            'status' => 'error',
            'message' => 'User not authenticated',
        ], 401);
    }

    // Fungsi untuk mendapatkan data pengguna yang sedang login
    public function profile()
    {
        $user = Auth::user();

        if ($user) {
            return response()->json([
                'success' => true,
                'user' => $user,
            ], 200);
        }

        return response()->json([
            'success' => false,
            'message' => 'User not authenticated',
        ], 401);
    }

    // Fungsi untuk logout
    public function logout()
    {
        Auth::logout();
        session()->flush();

        return redirect('/')->with('message', 'Logged out successfully');
    }
}