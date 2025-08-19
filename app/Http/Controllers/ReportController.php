<?php

namespace App\Http\Controllers;

use App\Models\Report;
use Illuminate\Http\Request;
use Inertia\Inertia;

class ReportController extends Controller
{
    public function index()
    {
        $reports = Report::latest()->get();
        return Inertia::render('Report/Index', compact('reports'));
    }

    public function create()
    {
        return Inertia::render('Report/Create');
    }


    public function store(Request $request)
    {
        $validated = $request->validate([
            'class_name' => 'required|string',
            'date' => 'required|date',
            'energy_type' => 'required|string',
            'amount' => 'required|numeric|min:0',
            'remarks' => 'nullable|string',
            'attachment' => 'nullable|file|max:2048',
        ]);

        Report::create($validated);

        return redirect()->route('report.index')->with('message', 'Report submitted successfully.');
    }

    public function adminIndex()
    {
        $reports = Report::orderBy('id', 'desc')->get();
        return Inertia::render('Admin/Reports', ['reports' => $reports]);
    }

    public function edit($id)
    {
        $report = Report::findOrFail($id);
        return Inertia::render('Admin/EditReport', ['report' => $report]);
    }

    public function update(Request $request, $id)
    {
        $report = Report::findOrFail($id);
        $report->update($request->validate([
            'class_name' => 'required',
            'date' => 'required|date',
            'energy_type' => 'required',
            'amount' => 'required|numeric',
            'remarks' => 'nullable',
        ]));
        return redirect()->route('admin.reports.index')->with('success', 'Report updated.');
    }

    public function destroy($id)
    {
        Report::destroy($id);
        return redirect()->route('admin.reports.index')->with('success', 'Report deleted.');
    }
}
