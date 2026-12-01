<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Illuminate\Support\Facades\Auth;

class AdminMiddleware
{
    public function handle(Request $request, Closure $next): Response
    {
        if (!Auth::check()) {
            return redirect()->route('admin.login');
        }

        $user = Auth::user();

        // Cek role admin
        if ($user->role !== 'admin') {
            Auth::logout();

            return redirect()->route('admin.login')
                ->withErrors([
                    'email' => 'Kamu tidak memiliki akses admin.'
                ]);
        }

        // Cek apakah email termasuk dalam daftar admin yang diizinkan
        $allowedEmails = config('admin.allowed_emails', []);

        if (!in_array(strtolower(trim($user->email)), $allowedEmails)) {
            Auth::logout();

            return redirect()->route('admin.login')
                ->withErrors([
                    'email' => 'Email ini tidak terdaftar sebagai admin yang diizinkan.'
                ]);
        }

        return $next($request);
    }
}
