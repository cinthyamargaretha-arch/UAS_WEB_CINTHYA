<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class AdminController extends Controller
{
    public function index() {
        $totalSiswa = User::where('role', 'siswa')->count();
        $totalGuru = User::where('role', 'guru')->count();
        return view('admin.dashboard', compact('totalSiswa', 'totalGuru'));
    }

    public function userIndex() {
        $users = User::all();
        return view('admin.users_index', compact('users'));
    }

    public function storeUser(Request $request) {
        $request->validate([
            'name' => 'required', 'email' => 'required|email|unique:users', 'password' => 'required', 'role' => 'required'
        ]);

        User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => $request->role
        ]);

        return back()->with('success', 'User berhasil ditambahkan');
    }
}