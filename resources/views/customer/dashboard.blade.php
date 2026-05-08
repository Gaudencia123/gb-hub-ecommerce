<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Customer Dashboard | GB HUB</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css"/>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;600;800&display=swap');

        :root {
            --primary: #6366f1;
            --bg-dark: #020617;
        }

        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background-color: var(--bg-dark);
            color: #f8fafc;
            background-image:
                radial-gradient(circle at 0% 0%, rgba(99, 102, 241, 0.15) 0%, transparent 25%),
                radial-gradient(circle at 100% 100%, rgba(168, 85, 247, 0.1) 0%, transparent 25%);
            background-attachment: fixed;
        }

        .glass {
            background: rgba(255, 255, 255, 0.03);
            backdrop-filter: blur(16px);
            border: 1px solid rgba(255, 255, 255, 0.08);
            box-shadow: 0 4px 30px rgba(0, 0, 0, 0.1);
        }

        .glass-hover:hover {
            background: rgba(255, 255, 255, 0.05);
            border: 1px solid rgba(255, 255, 255, 0.15);
            transform: translateY(-2px);
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        }

        .stat-card::after {
            content: "";
            position: absolute;
            top: 0; right: 0;
            width: 100px; height: 100px;
            background: linear-gradient(45deg, transparent, rgba(99, 102, 241, 0.1));
            border-radius: 0 32px 0 100%;
        }

        /* Custom Scrollbar */
        ::-webkit-scrollbar { width: 6px; }
        ::-webkit-scrollbar-track { background: #020617; }
        ::-webkit-scrollbar-thumb { background: #1e293b; border-radius: 10px; }
        ::-webkit-scrollbar-thumb:hover { background: #6366f1; }
    </style>
</head>
<body class="p-4 md:p-12 min-h-screen">
    <div class="max-w-6xl mx-auto animate__animated animate__fadeIn">

        <!-- Header Section -->
        <header class="flex flex-col md:flex-row justify-between items-start md:items-center mb-12 gap-4">
            <div>
                <div class="flex items-center gap-2 mb-1">
                    <div class="w-8 h-8 bg-indigo-600 rounded-lg flex items-center justify-center font-black italic shadow-lg shadow-indigo-500/20">GB</div>
                    <h1 class="text-xl font-extrabold tracking-tighter text-white uppercase italic">HUB</h1>
                </div>
                <p class="text-slate-400 text-sm">
                    Habari, <span class="text-indigo-400 font-semibold">{{ auth()->user()->name }}</span> 👋
                </p>
            </div>

            <div class="flex items-center gap-4">
                <a href="/" class="text-xs font-bold uppercase tracking-widest text-slate-400 hover:text-white transition">Store Front</a>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="glass px-6 py-2.5 rounded-xl text-[10px] font-bold uppercase tracking-widest hover:bg-red-500 hover:text-white transition-all duration-300">
                        Logout
                    </button>
                </form>
            </div>
        </header>

        <!-- Stats Grid -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-12">
            <!-- Total Orders -->
            <div class="glass stat-card p-8 rounded-[32px] relative overflow-hidden group glass-hover">
                <div class="flex justify-between items-start mb-4">
                    <p class="text-slate-500 text-[10px] font-bold uppercase tracking-[0.2em]">Total Orders</p>
                    <div class="p-2 bg-indigo-500/10 rounded-lg text-indigo-400">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z" />
                        </svg>
                    </div>
                </div>
                <h2 class="text-4xl font-extrabold group-hover:scale-110 transition-transform duration-500">{{ $orders->count() }}</h2>
            </div>

            <!-- Pending Orders -->
            <div class="glass stat-card p-8 rounded-[32px] relative overflow-hidden group glass-hover">
                <div class="flex justify-between items-start mb-4">
                    <p class="text-slate-500 text-[10px] font-bold uppercase tracking-[0.2em]">Pending</p>
                    <div class="p-2 bg-yellow-500/10 rounded-lg text-yellow-500">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                    </div>
                </div>
                <h2 class="text-4xl font-extrabold text-yellow-500 group-hover:scale-110 transition-transform duration-500">
                    {{ $orders->where('status', 'pending')->count() }}
                </h2>
            </div>

            <!-- Account Status -->
            <div class="glass stat-card p-8 rounded-[32px] relative overflow-hidden group glass-hover">
                <div class="flex justify-between items-start mb-4">
                    <p class="text-slate-500 text-[10px] font-bold uppercase tracking-[0.2em]">Account Status</p>
                    <div class="p-2 bg-emerald-500/10 rounded-lg text-emerald-500">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z" />
                        </svg>
                    </div>
                </div>
                <h2 class="text-2xl font-black text-emerald-500 uppercase tracking-tight">
                    {{ auth()->user()->status ?? 'Active' }}
                </h2>
            </div>
        </div>

        <!-- Orders Table Section -->
        <div class="glass rounded-[32px] overflow-hidden border border-white/10 animate__animated animate__fadeInUp animate__delay-1s">
            <div class="p-8 border-b border-white/5 flex justify-between items-center bg-white/[0.01]">
                <div>
                    <h3 class="font-bold uppercase text-[10px] tracking-[0.3em] text-indigo-400">Recent Transactions</h3>
                    <p class="text-slate-500 text-xs mt-1">Hapa ni historia ya oda zako za karibuni.</p>
                </div>
                <a href="/" class="group flex items-center gap-2 text-white text-xs font-bold py-2 px-4 rounded-xl bg-indigo-600 hover:bg-indigo-500 transition-all shadow-lg shadow-indigo-500/20">
                    Buy More
                    <span class="group-hover:translate-x-1 transition-transform">→</span>
                </a>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="text-[10px] uppercase tracking-widest text-slate-500 bg-white/[0.02]">
                            <th class="px-8 py-5 font-bold">Order ID</th>
                            <th class="px-8 py-5 font-bold">Placed Date</th>
                            <th class="px-8 py-5 font-bold">Total Amount</th>
                            <th class="px-8 py-5 font-bold">Payment Status</th>
                        </tr>
                    </thead>
                    <tbody class="text-sm divide-y divide-white/5">
                        @forelse($orders as $order)
                        <tr class="hover:bg-indigo-500/[0.03] transition-colors group">
                            <td class="px-8 py-6">
                                <span class="font-mono text-indigo-400 font-bold">#{{ $order->id }}</span>
                            </td>
                            <td class="px-8 py-6 text-slate-400 group-hover:text-slate-200 transition-colors">
                                {{ $order->created_at->format('M d, Y') }}
                            </td>
                            <td class="px-8 py-6 font-extrabold text-slate-200">
                                {{ number_format($order->total_price) }} <span class="text-[10px] text-slate-500 ml-1 font-normal">TZS</span>
                            </td>
                            <td class="px-8 py-6">
                                @php
                                    $statusClasses = [
                                        'completed' => 'bg-emerald-500/10 text-emerald-500 border-emerald-500/20',
                                        'pending' => 'bg-yellow-500/10 text-yellow-500 border-yellow-500/20',
                                        'cancelled' => 'bg-red-500/10 text-red-500 border-red-500/20',
                                    ];
                                    $class = $statusClasses[$order->status] ?? 'bg-slate-500/10 text-slate-500 border-slate-500/20';
                                @endphp
                                <span class="px-4 py-1.5 rounded-full text-[9px] font-black uppercase tracking-tighter border {{ $class }}">
                                    {{ $order->status }}
                                </span>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="4" class="px-8 py-20 text-center">
                                <div class="flex flex-col items-center opacity-20">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-12 w-12 mb-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z" />
                                    </svg>
                                    <p class="text-sm font-medium">Bado haujafanya manunuzi yoyote.</p>
                                </div>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="p-6 bg-white/[0.01] border-t border-white/5 text-center">
                <p class="text-[10px] text-slate-600 font-bold uppercase tracking-widest">© 2026 GB HUB PLATFORM • SECURE DASHBOARD</p>
            </div>
        </div>
    </div>
</body>
</html>
