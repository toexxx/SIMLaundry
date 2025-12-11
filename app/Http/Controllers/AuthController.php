<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\User;

class AuthController extends Controller
{
    // ==================== 1. TAMPILKAN FORM LOGIN ====================
    // Menampilkan halaman login untuk user
    public function showLoginForm()
    {
        return view('auth.login');
    }

    // ==================== 2. PROSES LOGIN USER ====================
    // Memproses data login yang dikirim dari form
    public function login(Request $request)
    {
        // Validasi input username dan password
        $request->validate([
            'username' => 'required|string',
            'password' => 'required|string',
        ]);

        // ==================== 3. COBA LOGIN DENGAN CREDENTIAL ====================
        // Mencocokkan username dan password dengan database
        if (Auth::attempt([
            'username' => $request->username,
            'password' => $request->password
        ], $request->remember)) {
            
            // ==================== 4. REGENERATE SESSION ====================
            // Mencegah session fixation attack
            $request->session()->regenerate();
            
            // ==================== 5. REDIRECT KE DASHBOARD ====================
            // Mengarahkan user ke halaman dashboard setelah login sukses
            return redirect()->intended('/dashboard');
        }

        // ==================== 6. JIKA LOGIN GAGAL ====================
        // Kembali ke halaman login dengan pesan error
        return back()->withErrors([
            'username' => 'Username atau password salah.',
        ])->onlyInput('username');
    }

    // ==================== 7. PROSES LOGOUT USER ====================
    // Mengakhiri session user dan mengarahkan ke halaman login
    public function logout(Request $request)
    {
        // Logout user dari sistem
        Auth::logout();
        
        // Invalidate session untuk keamanan
        $request->session()->invalidate();
        
        // Regenerate token CSRF untuk keamanan
        $request->session()->regenerateToken();
        
        // Redirect ke halaman login
        return redirect('/login');
    }
}