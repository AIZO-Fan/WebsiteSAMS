<?php

namespace App\Http\Controllers;

use App\Models\Permit;
use Illuminate\Http\Request;

class PermitController extends Controller
{
    public function index()
    {
        $permits = Permit::with('employee')->get();
        return view('permits.index', compact('permits'));
    }

    public function create()
    {
        $employees = Employee::all();
        return view('permits.create', compact('employees'));
    }

    public function store(Request $request)
    {
        Permit::create($request->all());
        return redirect()->route('permits.index');
    }

    public function show(Permit $permit)
    {
        return view('permits.show', compact('permit'));
    }

    public function edit(Permit $permit)
    {
        return view('permits.edit', compact('permit'));
    }

    public function update(Request $request, Permit $permit)
    {
        $permit->update($request->all());
        return redirect()->route('permits.index');
    }

    public function destroy(Permit $permit)
    {
        $permit->delete();
        return back();
    }
}
