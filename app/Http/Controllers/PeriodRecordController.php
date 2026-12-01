<?php

namespace App\Http\Controllers;

use App\Models\PeriodRecord;
use Illuminate\Http\Request;

class PeriodRecordController extends Controller
{
    public function index()
    {
        $records = PeriodRecord::latest()->get();

        return view('period_records.index', compact('records'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'start_date' => 'required|date',
            'end_date' => 'nullable|date|after_or_equal:start_date',
            'notes' => 'nullable|string',
        ]);

        PeriodRecord::create($validated);

        return redirect()
            ->route('period-records.index')
            ->with('success', 'Catatan menstruasi berhasil disimpan!');
    }
}

