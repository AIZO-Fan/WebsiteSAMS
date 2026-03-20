<?php

namespace App\Http\Controllers;

use App\Models\Resignation;
use Illuminate\Http\Request;

class ResignationController extends Controller
{
    public function index()
    {
        $resignations = Resignation::with('employee')->get();
        return view('resignations.index', compact('resignations'));
    }

    public function create()
    {
        $employees = Employee::all();
        return view('resignations.create', compact('employees'));
    }

    public function store(Request $request)
    {
        Resignation::create($request->all());
        return redirect()->route('resignations.index');
    }

    public function show(Resignation $resignation)
    {
        return view('resignations.show', compact('resignation'));
    }

    public function edit(Resignation $resignation)
    {
        return view('resignations.edit', compact('resignation'));
    }

    public function update(Request $request, Resignation $resignation)
    {
        $resignation->update($request->all());
        return redirect()->route('resignations.index');
    }

    public function destroy(Resignation $resignation)
    {
        $resignation->delete();
        return back();
    }
}
