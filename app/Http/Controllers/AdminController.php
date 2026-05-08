<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Product; // Hakikisha una Model ya Product
use App\Models\Order;   // Hakikisha una Model ya Order

class AdminController extends Controller
{
    /**
     * Dashboard Kuu ya Admin
     */
    public function index()
    {
        // 1. Takwimu za haraka kutoka Database
        $totalUsers = User::count();
        $totalSellers = User::where('role', 'seller')->count();
        $pendingSellersCount = User::where('role', 'seller')->where('status', 'pending')->count();

        // Mfano wa mapato (Revenue) - kama una table ya orders
        // $revenue = Order::where('status', 'completed')->sum('total_price');

        // 2. Orodha ya wauzaji wanaosubiri kupitishwa
        $pendingSellers = User::where('role', 'seller')
                             ->where('status', 'pending')
                             ->orderBy('created_at', 'desc')
                             ->get();

        return view('admin.dashboard', compact(
            'totalUsers',
            'totalSellers',
            'pendingSellersCount',
            'pendingSellers'
        ));
    }

    /**
     * Kupitisha Muuzaji (Verify Seller)
     */
    public function verify($id)
    {
        $user = User::findOrFail($id);
        $user->update(['status' => 'active']);

        return back()->with('success', 'Muuzaji amepitishwa kikamilifu!');
    }

    /**
     * Ukurasa wa Orodha ya Wauzaji Wote
     */
    public function sellersIndex()
    {
        $sellers = User::where('role', 'seller')->orderBy('created_at', 'desc')->get();
        return view('admin.sellers', compact('sellers'));
    }

    /**
     * Ukurasa wa Bidhaa Zote (Admin View)
     */
    public function productsIndex()
    {
        // Badala ya return string, tunavuta bidhaa halisi
        // $products = Product::with('user')->get();
        // return view('admin.products', compact('products'));

        return view('admin.products'); // Hakikisha umetengeneza resources/views/admin/products.blade.php
    }

    /**
     * Ukurasa wa Oda Zote
     */
    public function ordersIndex()
    {
        // $orders = Order::latest()->get();
        // return view('admin.orders', compact('orders'));

        return view('admin.orders'); // Hakikisha umetengeneza resources/views/admin/orders.blade.php
    }
}
