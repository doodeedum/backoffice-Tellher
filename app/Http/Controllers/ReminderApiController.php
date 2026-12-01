<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ReminderApiController extends Controller
{
    public function index(Request $request)
    {
        $request->validate([
            'user_id' => 'required|integer|exists:users,id'
        ]);

        $reminders = DB::table('reminders')
            ->where('user_id', $request->user_id)
            ->orderBy('reminder_id')
            ->get();

        return response()->json([
            'message' => 'Data pengingat berhasil diambil',
            'data' => $reminders
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'user_id' => 'required|integer|exists:users,id',
            'reminder_type' => 'required|string|max:255',
            'reminder_date' => 'required|date',
            'reminder_time' => 'required',
            'status' => 'required|string|max:255',
        ]);

        $existing = DB::table('reminders')
            ->where('user_id', $validated['user_id'])
            ->where('reminder_type', $validated['reminder_type'])
            ->first();

        if ($existing) {
            DB::table('reminders')
                ->where('reminder_id', $existing->reminder_id)
                ->update([
                    'reminder_date' => $validated['reminder_date'],
                    'reminder_time' => $validated['reminder_time'],
                    'status' => $validated['status'],
                ]);

            $id = $existing->reminder_id;
        } else {
            $id = DB::table('reminders')->insertGetId([
                'user_id' => $validated['user_id'],
                'reminder_type' => $validated['reminder_type'],
                'reminder_date' => $validated['reminder_date'],
                'reminder_time' => $validated['reminder_time'],
                'status' => $validated['status'],
            ]);
        }

        $reminder = DB::table('reminders')
            ->where('reminder_id', $id)
            ->first();

        return response()->json([
            'message' => 'Pengingat berhasil disimpan',
            'data' => $reminder
        ]);
    }
}