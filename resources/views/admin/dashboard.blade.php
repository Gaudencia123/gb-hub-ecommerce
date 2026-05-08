<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard | GB HUB</title>

    <!-- Scripts & Frameworks -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script defer src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css"/>

    <style>
        @import url('https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;600;800&display=swap');

        body {
            font-family: 'Outfit', sans-serif;
            background-color: #020617;
            color: white;
            overflow-x: hidden;
        }

        .glass {
            background: rgba(255, 255, 255, 0.02);
            backdrop-filter: blur(12px);
            border: 1px solid rgba(255, 255, 255, 0.05);
        }

        .sidebar-transition {
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        }

        ::-webkit-scrollbar { width: 6px; }
        ::-webkit-scrollbar-track { background: #020617; }
        ::-webkit-scrollbar-thumb { background: #6366f1; border-radius: 10px; }

        .stat-card:hover {
            transform: translateY(-5px);
            transition: all 0.3s ease;
            background: rgba(255, 255, 255, 0.04);
        }
    </style>
</head>
<body class="flex min-h-screen" x-data="{ sidebarOpen: true }">

    <!-- SIDEBAR ILIYOBORESHWA -->
    <aside
        :class="sidebarOpen ? 'w-64' : 'w-20'"
        class="glass border-r border-white/5 flex flex-col sidebar-transition sticky top-0 h-screen z-50 overflow-hidden">

        <!-- Logo Section -->
        <div class="p-8 flex items-center">
            <div class="w-10 h-10 bg-indigo-600 rounded-xl flex-shrink-0 flex items-center justify-center font-bold text-xl shadow-lg shadow-indigo-500/20 text-white">G</div>
            <h1 x-show="sidebarOpen" x-transition.opacity class="ml-4 text-2xl font-black tracking-tighter text-indigo-500 whitespace-nowrap uppercase">GB HUB</h1>
        </div>

        <!-- Full Navigation Links -->
        <nav class="flex-1 px-4 space-y-2 mt-4">
            <div x-show="sidebarOpen" class="px-4 mb-2 text-[10px] uppercase tracking-[0.2em] text-gray-500 font-bold">Main Menu</div>

            <a href="{{ route('admin.dashboard') }}"
               class="flex items-center p-4 rounded-xl {{ request()->routeIs('admin.dashboard') ? 'text-indigo-400 bg-indigo-500/10 font-bold' : 'text-gray-400 hover:text-white hover:bg-white/5' }} transition-all group">
                <span class="text-xl group-hover:scale-110 transition">📊</span>
                <span x-show="sidebarOpen" class="ml-4 whitespace-nowrap">Admin Dashboard</span>
            </a>

            <a href="{{ route('admin.sellers.index') }}"
               class="flex items-center p-4 rounded-xl text-gray-400 hover:text-white hover:bg-white/5 transition-all group">
                <span class="text-xl group-hover:scale-110 transition">👥</span>
                <span x-show="sidebarOpen" class="ml-4 whitespace-nowrap">Manage Sellers</span>
            </a>

            <a href="{{ route('admin.products.index') }}"
               class="flex items-center p-4 rounded-xl text-gray-400 hover:text-white hover:bg-white/5 transition-all group">
                <span class="text-xl group-hover:scale-110 transition">📦</span>
                <span x-show="sidebarOpen" class="ml-4 whitespace-nowrap">Product Catalog</span>
            </a>

            <a href="{{ route('admin.orders.index') }}"
               class="flex items-center p-4 rounded-xl text-gray-400 hover:text-white hover:bg-white/5 transition-all group">
                <span class="text-xl group-hover:scale-110 transition">💰</span>
                <span x-show="sidebarOpen" class="ml-4 whitespace-nowrap">Orders & Sales</span>
            </a>

            <div x-show="sidebarOpen" class="px-4 mt-8 mb-2 text-[10px] uppercase tracking-[0.2em] text-gray-500 font-bold">Settings</div>

            <a href="#" class="flex items-center p-4 rounded-xl text-gray-400 hover:text-white hover:bg-white/5 transition-all group">
                <span class="text-xl group-hover:scale-110 transition">⚙️</span>
                <span x-show="sidebarOpen" class="ml-4 whitespace-nowrap">System Settings</span>
            </a>
        </nav>

        <!-- Logout Section -->
        <div class="p-6">
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button class="w-full bg-red-500/5 text-red-500 p-3 rounded-xl border border-red-500/10 hover:bg-red-500 hover:text-white transition-all flex items-center justify-center group">
                    <span class="group-hover:scale-110 transition">🚪</span>
                    <span x-show="sidebarOpen" class="ml-2 font-bold uppercase text-xs tracking-widest">Logout</span>
                </button>
            </form>
        </div>
    </aside>

    <!-- Main Content Area -->
    <main class="flex-1 flex flex-col h-screen overflow-y-auto overflow-x-hidden">

        <!-- Header -->
        <header class="p-6 glass flex justify-between items-center sticky top-0 z-40 border-b border-white/5 bg-slate-950/50">
            <div class="flex items-center">
                <button @click="sidebarOpen = !sidebarOpen" class="p-2 bg-white/5 rounded-lg hover:bg-white/10 transition mr-4 text-indigo-400">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16m-7 6h7"></path>
                    </svg>
                </button>
                <h2 class="text-xl font-bold tracking-tight italic">Admin Overview</h2>
            </div>

            <div class="flex items-center space-x-4">
                <div class="text-right hidden md:block leading-tight">
                    <p class="text-sm font-black">{{ Auth::user()->name }}</p>
                    <p class="text-[10px] text-indigo-400 uppercase tracking-[0.2em] font-bold">Super Admin</p>
                </div>
                <div class="w-12 h-12 rounded-2xl bg-indigo-600 flex items-center justify-center font-bold ring-4 ring-indigo-500/10 shadow-xl">
                    {{ substr(Auth::user()->name, 0, 1) }}
                </div>
            </div>
        </header>

        <!-- Dashboard Content -->
        <section class="p-8 space-y-8 animate__animated animate__fadeIn">

            <!-- Statistics Row -->
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
                <div class="glass p-6 rounded-[32px] border-b-4 border-indigo-500 stat-card">
                    <p class="text-gray-400 text-[10px] uppercase tracking-widest mb-1 font-bold">Total Users</p>
                    <h3 class="text-4xl font-black">{{ number_format($totalUsers) }}</h3>
                </div>
                <div class="glass p-6 rounded-[32px] border-b-4 border-emerald-500 stat-card">
                    <p class="text-gray-400 text-[10px] uppercase tracking-widest mb-1 font-bold">Active Sellers</p>
                    <h3 class="text-4xl font-black text-emerald-400">{{ number_format($totalSellers) }}</h3>
                </div>
                <div class="glass p-6 rounded-[32px] border-b-4 border-yellow-500 stat-card">
                    <p class="text-gray-400 text-[10px] uppercase tracking-widest mb-1 font-bold">Pending Approval</p>
                    <h3 class="text-4xl font-black text-yellow-500">{{ number_format($pendingSellersCount) }}</h3>
                </div>
                <div class="glass p-6 rounded-[32px] border-b-4 border-purple-500 stat-card text-purple-400">
                    <p class="text-gray-400 text-[10px] uppercase tracking-widest mb-1 font-bold">Monthly Revenue</p>
                    <h3 class="text-4xl font-black">0 <span class="text-sm font-normal">TZS</span></h3>
                </div>
            </div>

            <!-- Enhanced Chart Section -->
            <div class="glass p-10 rounded-[48px] border border-white/10 shadow-2xl relative">
                <div class="flex flex-col md:flex-row justify-between items-start md:items-center mb-10 gap-4">
                    <div>
                        <h3 class="text-xl font-black text-indigo-400 uppercase text-[10px] tracking-[0.3em]">Sales Analytics</h3>
                        <p class="text-gray-500 text-sm mt-1">Monthly business growth metrics</p>
                    </div>
                    <a href="{{ route('admin.sellers.index') }}" class="glass px-6 py-2 rounded-full text-[10px] font-black uppercase tracking-widest hover:bg-indigo-600 transition-all">
                        Pending Verifications →
                    </a>
                </div>

                <div class="h-[450px] w-full">
                    <canvas id="salesBarChart"></canvas>
                </div>
            </div>

            <!-- Footer -->
            <div class="text-[10px] text-gray-700 uppercase tracking-[0.5em] text-center pt-8 font-bold">
                GB HUB Management Platform &copy; 2026
            </div>
        </section>
    </main>

    <!-- Chart Configuration -->
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const ctx = document.getElementById('salesBarChart').getContext('2d');
            const gradient = ctx.createLinearGradient(0, 0, 0, 400);
            gradient.addColorStop(0, '#6366f1');
            gradient.addColorStop(1, 'rgba(99, 102, 241, 0)');

            new Chart(ctx, {
                type: 'bar',
                data: {
                    labels: ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul'],
                    datasets: [{
                        label: 'Sales (TZS)',
                        data: [450000, 720000, 580000, 1250000, 980000, 1500000, 1100000],
                        backgroundColor: gradient,
                        hoverBackgroundColor: '#818cf8',
                        borderRadius: 12,
                        barPercentage: 0.5
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: { legend: { display: false } },
                    scales: {
                        y: {
                            grid: { color: 'rgba(255,255,255,0.03)' },
                            ticks: { color: '#475569', font: { family: 'Outfit' } }
                        },
                        x: {
                            grid: { display: false },
                            ticks: { color: '#475569', font: { family: 'Outfit' } }
                        }
                    }
                }
            });
        });
    </script>
</body>
</html>
