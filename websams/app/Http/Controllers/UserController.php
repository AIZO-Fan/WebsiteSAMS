<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
    // =========================
    // LIST (optional, jarang dipakai)
    // =========================
    public function index()
    {
        $users = User::latest()->get();
        return view('users.index', compact('users'));
    }

    // =========================
    // FORM CREATE
    // =========================
    public function create()
    {
        return view('users.create');
    }

    // =========================
    // SIMPAN USER
    // =========================
    public function store(Request $request)
    {
        $request->validate([
            'username' => 'required|unique:users',
            'name' => 'required',
            'password' => 'required|min:4',
            'role' => 'required|in:admin,chief,employee'
        ]);

        $user = User::create([
            'username' => $request->username,
            'name' => $request->name,
            'password' => Hash::make($request->password),
            'role' => $request->role,
        ]);

        // 🔥 REDIRECT OTOMATIS SESUAI ROLE
        if ($user->role == 'chief') {
            return redirect()->route('accounts.chiefs')
                ->with('success', 'User Chief berhasil ditambahkan');
        }

        if ($user->role == 'employee') {
            return redirect()->route('accounts.employees')
                ->with('success', 'User Employee berhasil ditambahkan');
        }

        // default (admin)
        return redirect()->route('dashboard')
            ->with('success', 'User Admin berhasil ditambahkan');
    }

    // =========================
    // HAPUS USER
    // =========================
    public function destroy(User $user)
    {
        $user->delete();
        return back()->with('success', 'User berhasil dihapus');
    }

    // =========================
    // LIST CHIEF
    // =========================
    public function chiefs()
    {
        $users = User::where('role', 'chief')->latest()->get();
        return view('accounts.chiefs', compact('users'));
    }

    // =========================
    // LIST EMPLOYEE
    // =========================
    public function employees()
    {
        $users = User::where('role', 'employee')->latest()->get();
        return view('accounts.employees', compact('users'));
    }
}
