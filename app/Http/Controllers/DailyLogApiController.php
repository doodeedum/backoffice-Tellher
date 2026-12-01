<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DailyLogApiController extends Controller
{
    // Mengambil catatan berdasarkan user dan tanggal
    public function index(Request $request)
    {
        $validated = $request->validate([
            'user_id' => 'required|integer|exists:users,id',
            'log_date' => 'required|date',
        ]);

        $log = DB::table('daily_logs')
            ->where('user_id', $validated['user_id'])
            ->where('log_date', $validated['log_date'])
            ->first();

        if (!$log) {
            return response()->json([
                'message' => 'Catatan belum tersedia',
                'data' => null
            ]);
        }

        $symptoms = DB::table('daily_log_symptoms')
            ->join('symptoms', 'daily_log_symptoms.symptom_id', '=', 'symptoms.symptom_id')
            ->where('daily_log_symptoms.log_id', $log->log_id)
            ->select(
                'symptoms.symptom_name',
                'daily_log_symptoms.severity_level'
            )
            ->get();

        return response()->json([
            'message' => 'Catatan berhasil diambil',
            'data' => [
                'log_id' => $log->log_id,
                'log_date' => $log->log_date,
                'mood' => $log->mood,
                'notes' => $log->notes,
                'symptoms' => $symptoms
            ]
        ]);
    }

    // Menyimpan atau memperbarui catatan harian
    public function store(Request $request)
    {
        $validated = $request->validate([
            'user_id' => 'required|integer|exists:users,id',
            'log_date' => 'required|date',
            'mood' => 'nullable|string|max:255',
            'notes' => 'nullable|string|max:140',
            'severity_level' => 'required|integer|min:1|max:5',
            'symptoms' => 'nullable|array',
            'symptoms.*' => 'string'
        ]);

        return DB::transaction(function () use ($validated) {

            // Cari catatan pada user dan tanggal yang sama
            $log = DB::table('daily_logs')
                ->where('user_id', $validated['user_id'])
                ->where('log_date', $validated['log_date'])
                ->first();

            if ($log) {
                DB::table('daily_logs')
                    ->where('log_id', $log->log_id)
                    ->update([
                        'mood' => $validated['mood'] ?? null,
                        'notes' => $validated['notes'] ?? null
                    ]);

                $logId = $log->log_id;

                // Hapus hubungan gejala sebelumnya
                DB::table('daily_log_symptoms')
                    ->where('log_id', $logId)
                    ->delete();
            } else {
                $logId = DB::table('daily_logs')->insertGetId([
                    'user_id' => $validated['user_id'],
                    'log_date' => $validated['log_date'],
                    'mood' => $validated['mood'] ?? null,
                    'notes' => $validated['notes'] ?? null
                ], 'log_id');
            }

            // Simpan gejala yang dipilih berdasarkan nama di database
            $symptomNames = $validated['symptoms'] ?? [];

            foreach ($symptomNames as $symptomName) {
                $symptom = DB::table('symptoms')
                    ->where('symptom_name', $symptomName)
                    ->first();

                if (!$symptom) {
                    throw new \Exception(
                        'Gejala tidak ditemukan: ' . $symptomName
                    );
                }

                DB::table('daily_log_symptoms')->insert([
                    'log_id' => $logId,
                    'symptom_id' => $symptom->symptom_id,
                    'severity_level' => $validated['severity_level']
                ]);
            }

            return response()->json([
                'message' => 'Catatan harian berhasil disimpan',
                'log_id' => $logId
            ], 201);
        });
    }
}