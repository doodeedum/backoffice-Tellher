<?php

namespace App\Http\Controllers;

use App\Models\Journal;
use Illuminate\Http\Request;

class JournalApiController extends Controller
{
    // Menampilkan jurnal milik user
    public function index(Request $request)
    {
        $request->validate([
            'user_id' => 'required|integer|exists:users,id'
        ]);

        $journals = Journal::where('user_id', $request->user_id)
            ->orderBy('created_at', 'desc')
            ->get();

        return response()->json([
            'success' => true,
            'data' => $journals
        ]);
    }

    // Menyimpan jurnal
    public function store(Request $request)
    {
        $validated = $request->validate([
            'user_id' => 'required|integer|exists:users,id',
            'note' => 'required|string'
        ]);

        $journal = Journal::create($validated);

        return response()->json([
            'success' => true,
            'message' => 'Jurnal berhasil disimpan.',
            'data' => $journal
        ], 201);
    }

    // Menghapus jurnal
    public function destroy(Request $request, $id)
    {
        $request->validate([
            'user_id' => 'required|integer|exists:users,id'
        ]);

        $journal = Journal::where('id', $id)
            ->where('user_id', $request->user_id)
            ->first();

        if (!$journal) {
            return response()->json([
                'success' => false,
                'message' => 'Jurnal tidak ditemukan.'
            ], 404);
        }

        $journal->delete();

        return response()->json([
            'success' => true,
            'message' => 'Jurnal berhasil dihapus.'
        ]);
    }
}