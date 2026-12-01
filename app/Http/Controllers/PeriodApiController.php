<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PeriodApiController extends Controller
{
    // Mengambil catatan periode berdasarkan user
    public function index(Request $request)
    {
        $request->validate([
            'user_id' => 'required|integer|exists:users,id',
        ]);

        $periods = DB::table('period_records')
            ->where('user_id', $request->user_id)
            ->orderBy('start_date', 'desc')
            ->get();

        return response()->json([
            'message' => 'Data periode berhasil diambil',
            'data' => $periods,
        ]);
    }

    // Menyimpan catatan periode
    public function store(Request $request)
    {
        $validated = $request->validate([
            'user_id' => 'required|integer|exists:users,id',
            'start_date' => 'required|date',
            'end_date' => 'nullable|date|after_or_equal:start_date',
            'flow_intensity' => 'nullable|string|max:255',
        ]);

        $id = DB::table('period_records')->insertGetId([
            'user_id' => $validated['user_id'],
            'start_date' => $validated['start_date'],
            'end_date' => $validated['end_date'] ?? null,
            'flow_intensity' => $validated['flow_intensity'] ?? null,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $period = DB::table('period_records')
            ->where('id', $id)
            ->first();

        return response()->json([
            'message' => 'Catatan periode berhasil disimpan',
            'data' => $period,
        ], 201);
    }
}
