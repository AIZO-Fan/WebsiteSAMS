<?php

namespace App\Http\Controllers;

use App\Models\Employee;
use App\Models\Grade; // 🔥 tambahkan ini
use Illuminate\Http\Request;

class EmployeeController extends Controller
{
    public function index()
    {
        $employees = Employee::with('grade')->latest()->get();
        return view('employees.index', compact('employees'));
    }

    public function create()
    {
        $grades = Grade::all();
        return view('employees.create', compact('grades'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'user_id' => 'required|exists:users,id',
            'grade_id' => 'required|exists:grades,id',
            'badge_number' => 'required',
            'status' => 'required'
        ]);

        Employee::create([
            'name' => $request->name,
            'user_id' => $request->user_id,
            'grade_id' => $request->grade_id,
            'badge_number' => $request->badge_number,
            'status' => $request->status,
            'last_duty_at' => now(),
            'created_by' => auth()->id(),
        ]);

        return redirect()->route('employees.index')
            ->with('success', 'Employee berhasil ditambahkan');
    }

    public function show(Employee $employee)
    {
        return view('employees.show', compact('employee'));
    }

    public function edit(Employee $employee)
    {
        $grades = Grade::all();
        return view('employees.edit', compact('employee', 'grades'));
    }

    public function update(Request $request, Employee $employee)
    {
        $request->validate([
            'name' => 'required',
            'grade_id' => 'required|exists:grades,id',
            'badge_number' => 'required',
            'status' => 'required'
        ]);

        $employee->update([
            'name' => $request->name,
            'grade_id' => $request->grade_id,
            'badge_number' => $request->badge_number,
            'status' => $request->status,
        ]);

        return redirect()->route('employees.index')
            ->with('success', 'Employee berhasil diupdate');
    }

    public function destroy(Employee $employee)
    {
        $employee->delete();
        return back()->with('success', 'Employee berhasil dihapus');
    }
}
