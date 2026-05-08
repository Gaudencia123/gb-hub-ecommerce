<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Illuminate\Support\Facades\Auth;

class RoleManager
{
    public function handle(Request $request, Closure $next, $role): Response
    {
        if (!Auth::check()) {
            return redirect()->route('login');
        }

        $user = Auth::user();

        // 1. Angalia kama Role inalingana
        if ($user->role !== $role) {
            return $this->redirectBasedOnRole($user->role);
        }

        // 2. Kama ni Muuzaji (Seller), hakikisha ameshakuwa Verified na Admin
        if ($user->role === 'seller' && !$user->is_verified) {
            // Unaweza kutengeneza view ya "waiting-approval"
            return response()->view('auth.waiting-approval');
        }

        return $next($request);
    }

    // Helper function ya kurudisha watu sehemu husika wasipokuwa na ruhusa
    private function redirectBasedOnRole($role)
    {
        switch ($role) {
            case 'admin': return redirect()->route('admin.dashboard');
            case 'seller': return redirect()->route('seller.dashboard');
            default: return redirect()->route('dashboard'); // Kwa customers
        }
    }
}
