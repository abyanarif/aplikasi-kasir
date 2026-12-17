<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\CashShift;
use Symfony\Component\HttpFoundation\Response;

class EnforceOpenShift
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        if ($request->is('login') || $request->is('logout') || $request->routeIs('login')) {
            return $next($request);
        }

        if (Auth::check()) {
            if (Auth::user()->isAdmin()) {
                if ($request->expectsJson()) {
                    return response()->json([
                        'success' => false,
                        'message' => 'Akses Ditolak: Akun Administrator tidak mengelola transaksi POS dan Shift Kasir.'
                    ], 403);
                }
                
                return redirect()->route('admin.dashboard')
                    ->with('error', 'Akses Ditolak: Akun Administrator tidak mengelola transaksi POS dan Shift Kasir.');
            }

            $hasOpenShift = CashShift::where('user_id', Auth::id())
                ->where('status', 'open')
                ->exists();

            if (!$hasOpenShift) {
                if ($request->expectsJson()) {
                    return response()->json([
                        'success' => false,
                        'message' => 'Anda harus membuka Shift Kasir terlebih dahulu sebelum melayani transaksi!'
                    ], 422);
                }
                
                return redirect()->route('cashier.shift-setup')
                    ->with('error', 'Harap masukkan modal awal laci kasir (Open Shift) terlebih dahulu.');
            }
        }

        return $next($request);
    }
}
