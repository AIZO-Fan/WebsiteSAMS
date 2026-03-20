<?php

namespace App\Http\Controllers;

use App\Models\Report;
use Illuminate\Http\Request;

class ReportController extends Controller
{
    public function index()
    {
        $reports = Report::with('employee')->latest()->get();
        return view('reports.index', compact('reports'));
    }

    public function create()
    {
        $employees = Employee::all();
        return view('reports.create', compact('employees'));
    }

    public function store(Request $request)
    {
        Report::create([
            ...$request->all(),
            'created_by' => auth()->id()
        ]);

        return redirect()->route('reports.index');
    }

    public function show(Report $report)
    {
        return view('reports.show', compact('report'));
    }

    public function edit(Report $report)
    {
        return view('reports.edit', compact('report'));
    }

    public function update(Request $request, Report $report)
    {
        $report->update($request->all());
        return redirect()->route('reports.index');
    }

    public function destroy(Report $report)
    {
        $report->delete();
        return back();
    }
}
