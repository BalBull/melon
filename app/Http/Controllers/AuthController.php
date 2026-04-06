<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class AuthController extends Controller
{
    // User database dengan role
    private $users = [
        [
            'phone' => '083800798705',
            'password' => 'ibalaja',
            'name' => 'Admin Parkir',
            'role' => 'admin'
        ],
        [
            'phone' => '082111111111',
            'password' => 'petugas123',
            'name' => 'Petugas Parkir',
            'role' => 'petugas'
        ],
        [
            'phone' => '081222222222',
            'password' => 'owner123',
            'name' => 'Pemilik Area Parkir',
            'role' => 'owner'
        ]
    ];

    public function showLogin()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'phone' => 'required|string',
            'password' => 'required|string',
        ]);

        // Debug: log credentials
        \Log::debug('Login attempt', [
            'phone' => $credentials['phone'],
            'password' => $credentials['password']
        ]);

        // Cari user berdasarkan phone dan password
        $user = null;
        foreach ($this->users as $u) {
            if ($u['phone'] === $credentials['phone'] && $u['password'] === $credentials['password']) {
                $user = $u;
                break;
            }
        }

        if ($user) {
            // Set session dengan cara yang lebih eksplisit
            session()->put('authenticated', true);
            session()->put('user_phone', $user['phone']);
            session()->put('user_name', $user['name']);
            session()->put('user_role', $user['role']);
            
            // Force save session
            session()->save();

            \Log::debug('Login successful', [
                'name' => $user['name'],
                'role' => $user['role'],
                'sessionAll' => session()->all()
            ]);

            return redirect()->route('dashboard.' . $user['role'])->with('success', 'Login berhasil!');
        }

        \Log::debug('Login failed - no matching user');

        return back()->with('error', 'Nomor telepon atau password salah');
    }

    public function logout()
    {
        session()->forget(['authenticated', 'user_phone', 'user_name', 'user_role']);
        return redirect()->route('login')->with('success', 'Logout berhasil');
    }
}
