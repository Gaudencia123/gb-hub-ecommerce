<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class UserController extends Controller
{
    public function dashboard()
    {
        // 1. Kagulia kama class ya Order ipo kabla ya kuitumia
        if (class_exists('App\Models\Order')) {
            try {
                $orders = \App\Models\Order::where('user_id', auth()->id())->latest()->get();
            } catch (\Exception $e) {
                $orders = collect();
            }
        } else {
            // Kama Class haipo kabisa, tengeneza list tupu isilete error
            $orders = collect();
        }

        return view('dashboard', compact('orders'));
    }
}
