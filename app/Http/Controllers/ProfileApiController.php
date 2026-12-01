<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ProfileApiController extends Controller
{
    // Mengambil data profil
    public function index(Request $request)
    {
        $request->validate([
            'user_id' => 'required|integer'
        ]);

        $profile = DB::table('user_profiles')
            ->where('user_id', $request->user_id)
            ->first();

        if (!$profile) {
            return response()->json([
                'success' => false,
                'message' => 'Profil belum tersedia'
            ], 404);
        }

        return response()->json([
            'success' => true,
            'data' => $profile
        ]);
    }

    // Menyimpan atau memperbarui data profil
   // Menyimpan atau memperbarui data profil
public function store(Request $request)
{
    $validated = $request->validate([
        'user_id' => 'required|integer|exists:users,id',
        'date_of_birth' => 'nullable|date',
        'average_cycle_length' => 'required|integer|min:15|max:45',
        'average_period_length' => 'required|integer|min:1|max:10'
    ]);

    $existingProfile = DB::table('user_profiles')
        ->where('user_id', $validated['user_id'])
        ->first();

    DB::table('user_profiles')->updateOrInsert(
        ['user_id' => $validated['user_id']],
        [
            'date_of_birth' => $validated['date_of_birth']
                ?? ($existingProfile->date_of_birth ?? null),
            'average_cycle_length' => $validated['average_cycle_length'],
            'average_period_length' => $validated['average_period_length']
        ]
    );

    $profile = DB::table('user_profiles')
        ->where('user_id', $validated['user_id'])
        ->first();

    return response()->json([
        'success' => true,
        'message' => 'Profil berhasil disimpan',
        'data' => $profile
    ]);
}

    // Mengubah nama profil
public function updateName(Request $request)
{
    $validated = $request->validate([
        'user_id' => 'required|integer|exists:users,id',
        'name' => 'required|string|max:255'
    ]);

    DB::table('users')
        ->where('id', $validated['user_id'])
        ->update([
            'name' => $validated['name']
        ]);

    $user = DB::table('users')
        ->where('id', $validated['user_id'])
        ->first();

    return response()->json([
        'success' => true,
        'message' => 'Nama berhasil diperbarui',
        'data' => $user
    ]);
}

// Mengambil nama dan email dari tabel users
public function getUserInfo(Request $request)
{
    $request->validate([
        'user_id' => 'required|integer|exists:users,id'
    ]);

    $user = DB::table('users')
        ->where('id', $request->user_id)
        ->select('id', 'name', 'email')
        ->first();

    return response()->json([
        'success' => true,
        'data' => $user
    ]);
}
}
