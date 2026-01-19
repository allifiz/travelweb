<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Session;
use App\Models\User;

class AuthController extends Controller
{
    /**
     * Tampilkan halaman login
     */
    public function showLogin()
    {
        // Jika sudah login, redirect ke dashboard
        if (Session::has('user_id')) {
            return redirect()->route('dashboard');
        }
        
        return view('auth.login');
    }

    /**
     * Proses login
     */
    public function login(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required|min:6',
        ], [
            'email.required' => 'Email harus diisi',
            'email.email' => 'Format email tidak valid',
            'password.required' => 'Password harus diisi',
            'password.min' => 'Password minimal 6 karakter',
        ]);

        // Cari user berdasarkan email
        $user = User::where('email', $request->email)->first();

        // Cek apakah user ada dan password benar
        if ($user && Hash::check($request->password, $user->password)) {
            // Simpan data user ke session
            Session::put('user_id', $user->id);
            Session::put('user_name', $user->name);
            Session::put('user_email', $user->email);
            
            // Update remember token jika diminta
            if ($request->has('remember')) {
                $user->remember_token = \Str::random(60);
                $user->save();
                
                // Set cookie untuk remember me (30 hari)
                cookie()->queue('remember_token', $user->remember_token, 43200);
            }

            return redirect()->route('dashboard')->with('success', 'Login berhasil! Selamat datang, ' . $user->name);
        }

        return back()->withErrors([
            'email' => 'Email atau password salah',
        ])->withInput($request->only('email'));
    }

    /**
     * Proses logout
     */
    public function logout()
    {
        Session::flush();
        cookie()->queue(cookie()->forget('remember_token'));
        
        return redirect()->route('login')->with('success', 'Logout berhasil');
    }

    /**
     * Tampilkan halaman change password
     */
    public function showChangePassword()
    {
        return view('auth.change-password');
    }

    /**
     * Proses change password
     */
    public function changePassword(Request $request)
    {
        $request->validate([
            'current_password' => 'required',
            'new_password' => 'required|min:6|confirmed',
        ], [
            'current_password.required' => 'Password lama harus diisi',
            'new_password.required' => 'Password baru harus diisi',
            'new_password.min' => 'Password baru minimal 6 karakter',
            'new_password.confirmed' => 'Konfirmasi password tidak cocok',
        ]);

        $user = User::find(Session::get('user_id'));

        // Cek apakah password lama benar
        if (!Hash::check($request->current_password, $user->password)) {
            return back()->withErrors([
                'current_password' => 'Password lama tidak sesuai',
            ]);
        }

        // Cek apakah password baru sama dengan password lama
        if (Hash::check($request->new_password, $user->password)) {
            return back()->withErrors([
                'new_password' => 'Password baru tidak boleh sama dengan password lama',
            ]);
        }

        // Update password
        $user->password = Hash::make($request->new_password);
        $user->save();

        return back()->with('success', 'Password berhasil diubah');
    }

    /**
     * Tampilkan halaman dashboard
     */
    public function dashboard()
    {
        $user = User::find(Session::get('user_id'));
        return view('dashboard', compact('user'));
    }

    /**
     * Tampilkan halaman driver online
     */
    public function driverOnline()
    {
        return view('admin.driver-online');
    }

    /**
     * Tampilkan halaman paket offroad
     */
    public function paketOffroad()
    {
        return view('admin.paket-offroad');
    }

    /**
     * Tampilkan halaman data driver
     */
    public function dataDriver()
    {
        return view('admin.data-driver');
    }

    /**
     * Tampilkan halaman orderan masuk
     */
    public function orderanMasuk()
    {
        return view('admin.orderan-masuk');
    }

    /**
     * Tampilkan halaman jadwal (detail orderan)
     */
    public function jadwal()
    {
        return view('admin.jadwal');
    }

    /**
     * Tampilkan halaman pengaturan
     */
    public function pengaturan()
    {
        $user = User::find(Session::get('user_id'));
        return view('admin.pengaturan', compact('user'));
    }

    /**
     * Update profil user
     */
    public function updateProfile(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255|unique:users,email,' . Session::get('user_id'),
            'phone' => 'nullable|string|max:20',
            'address' => 'nullable|string|max:500',
        ], [
            'name.required' => 'Nama wajib diisi',
            'email.required' => 'Email wajib diisi',
            'email.email' => 'Format email tidak valid',
            'email.unique' => 'Email sudah digunakan',
        ]);

        $user = User::find(Session::get('user_id'));
        
        if (!$user) {
            return response()->json([
                'success' => false,
                'message' => 'User tidak ditemukan'
            ], 404);
        }

        $user->name = $request->name;
        $user->email = $request->email;
        $user->phone = $request->phone;
        $user->address = $request->address;
        $user->save();

        // Update session data
        Session::put('user_name', $user->name);
        Session::put('user_email', $user->email);

        return response()->json([
            'success' => true,
            'message' => 'Profil berhasil diperbarui',
            'user' => $user
        ]);
    }

    /**
     * Upload avatar
     */
    public function uploadAvatar(Request $request)
    {
        $request->validate([
            'avatar' => 'required|image|mimes:jpeg,png,jpg,gif|max:2048',
        ], [
            'avatar.required' => 'File avatar wajib dipilih',
            'avatar.image' => 'File harus berupa gambar',
            'avatar.mimes' => 'Format file harus jpeg, png, jpg, atau gif',
            'avatar.max' => 'Ukuran file maksimal 2MB',
        ]);

        $user = User::find(Session::get('user_id'));
        
        if (!$user) {
            return response()->json([
                'success' => false,
                'message' => 'User tidak ditemukan'
            ], 404);
        }

        // Delete old avatar if exists
        if ($user->avatar && file_exists(public_path('uploads/avatars/' . $user->avatar))) {
            unlink(public_path('uploads/avatars/' . $user->avatar));
        }

        // Upload new avatar
        $file = $request->file('avatar');
        $filename = time() . '_' . uniqid() . '.' . $file->getClientOriginalExtension();
        
        // Create directory if not exists
        $uploadPath = public_path('uploads/avatars');
        if (!file_exists($uploadPath)) {
            mkdir($uploadPath, 0777, true);
        }
        
        $file->move($uploadPath, $filename);

        $user->avatar = $filename;
        $user->save();

        return response()->json([
            'success' => true,
            'message' => 'Foto profil berhasil diupload',
            'avatar_url' => asset('uploads/avatars/' . $filename)
        ]);
    }

    /**
     * Hapus avatar
     */
    public function deleteAvatar()
    {
        $user = User::find(Session::get('user_id'));
        
        if (!$user) {
            return response()->json([
                'success' => false,
                'message' => 'User tidak ditemukan'
            ], 404);
        }

        // Delete avatar file
        if ($user->avatar && file_exists(public_path('uploads/avatars/' . $user->avatar))) {
            unlink(public_path('uploads/avatars/' . $user->avatar));
        }

        $user->avatar = null;
        $user->save();

        return response()->json([
            'success' => true,
            'message' => 'Foto profil berhasil dihapus'
        ]);
    }

    /**
     * Update password dari pengaturan
     */
    public function updatePassword(Request $request)
    {
        $request->validate([
            'current_password' => 'required',
            'new_password' => 'required|min:8',
            'confirm_password' => 'required|same:new_password',
        ], [
            'current_password.required' => 'Password lama wajib diisi',
            'new_password.required' => 'Password baru wajib diisi',
            'new_password.min' => 'Password baru minimal 8 karakter',
            'confirm_password.required' => 'Konfirmasi password wajib diisi',
            'confirm_password.same' => 'Konfirmasi password tidak cocok',
        ]);

        $user = User::find(Session::get('user_id'));

        if (!$user) {
            return response()->json([
                'success' => false,
                'message' => 'User tidak ditemukan'
            ], 404);
        }

        // Cek apakah password lama benar
        if (!Hash::check($request->current_password, $user->password)) {
            return response()->json([
                'success' => false,
                'message' => 'Password lama tidak sesuai'
            ], 400);
        }

        // Cek apakah password baru sama dengan password lama
        if (Hash::check($request->new_password, $user->password)) {
            return response()->json([
                'success' => false,
                'message' => 'Password baru tidak boleh sama dengan password lama'
            ], 400);
        }

        // Update password
        $user->password = Hash::make($request->new_password);
        $user->save();

        return response()->json([
            'success' => true,
            'message' => 'Password berhasil diubah'
        ]);
    }
}
