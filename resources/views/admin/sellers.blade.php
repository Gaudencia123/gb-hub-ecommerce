<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Sellers | GB HUB</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script defer src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css"/>

    <style>
        @import url('https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;600;800&display=swap');
        body { font-family: 'Outfit', sans-serif; background-color: #020617; color: white; overflow-x: hidden; }
        .glass { background: rgba(255, 255, 255, 0.02); backdrop-filter: blur(12px); border: 1px solid rgba(255, 255, 255, 0.05); }
        .btn-glow:hover { box-shadow: 0 0 15px rgba(99, 102, 241, 0.4); }
        ::-webkit-scrollbar { width: 5px; }
        ::-webkit-scrollbar-thumb { background: #6366f1; border-radius: 10px; }
    </style>
</head>
<body class="p-4 md:p-12 min-h-screen bg-[radial-gradient(circle_at_top_right,_var(--tw-gradient-stops))] from-indigo-900/20 via-slate-950 to-slate-950">

    <div class="max-w-6xl mx-auto animate__animated animate__fadeIn">

        <!-- Header Section -->
        <div class="flex flex-col md:flex-row justify-between items-start md:items-center mb-12 gap-6">
            <div>
                <h1 class="text-4xl font-black tracking-tighter bg-gradient-to-r from-indigo-400 to-cyan-400 bg-clip-text text-transparent">
                    Seller Management
                </h1>
                <p class="text-gray-500 mt-2 font-medium text-sm uppercase tracking-widest">Orodha ya wauzaji wote wa GB HUB</p>
            </div>
            <a href="{{ route('admin.dashboard') }}" class="glass px-6 py-3 rounded-2xl text-gray-400 hover:text-white hover:bg-white/5 transition-all flex items-center group">
                <span class="mr-2 group-hover:-translate-x-1 transition-transform">←</span> Back to Dashboard
            </a>
        </div>

        <!-- Table Container -->
        <div class="glass rounded-[40px] overflow-hidden shadow-2xl border border-white/5 animate__animated animate__slideInUp">
            <div class="overflow-x-auto">
                <table class="w-full text-left">
                    <thead>
                        <tr class="bg-white/5 text-gray-400 text-[10px] uppercase tracking-[0.2em]">
                            <th class="p-8">Muuzaji</th>
                            <th class="p-8">Mawasiliano</th>
                            <th class="p-8">Tarehe ya Kujiunga</th>
                            <th class="p-8 text-right">Hali / Action</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-white/5">
                        @forelse($sellers as $seller)
                        <tr class="hover:bg-white/[0.03] transition-colors group">
                            <td class="p-8">
                                <div class="flex items-center">
                                    <div class="w-12 h-12 rounded-2xl bg-indigo-500/10 flex items-center justify-center text-indigo-400 font-bold border border-indigo-500/20 mr-4 group-hover:scale-110 transition-transform">
                                        {{ substr($seller->name, 0, 1) }}
                                    </div>
                                    <div>
                                        <p class="font-bold text-gray-200 group-hover:text-white transition-colors">{{ $seller->name }}</p>
                                        <p class="text-xs text-gray-500 italic">ID: #00{{ $seller->id }}</p>
                                    </div>
                                </div>
                            </td>
                            <td class="p-8">
                                <p class="text-gray-300 font-medium">{{ $seller->email }}</p>
                            </td>
                            <td class="p-8 text-gray-400">
                                <div class="flex flex-col">
                                    <span class="text-sm font-semibold">{{ $seller->created_at->format('d M, Y') }}</span>
                                    <span class="text-[10px] opacity-50">{{ $seller->created_at->diffForHumans() }}</span>
                                </div>
                            </td>
                            <td class="p-8 text-right">
                                <!-- Form ya kubadilisha Status -->
                                <form action="{{ route('admin.verify', $seller->id) }}" method="POST">
                                    @csrf
                                    @if($seller->is_verified)
                                        <button type="submit" class="bg-emerald-500/10 text-emerald-500 px-6 py-2 rounded-xl text-[11px] font-black uppercase tracking-wider border border-emerald-500/20 hover:bg-red-500 hover:text-white hover:border-red-500 transition-all btn-glow group/btn">
                                            <span class="group-hover/btn:hidden">Verified ✅</span>
                                            <span class="hidden group-hover/btn:inline">Revoke access? ❌</span>
                                        </button>
                                    @else
                                        <button type="submit" class="bg-yellow-500 text-black px-6 py-2 rounded-xl text-[11px] font-black uppercase tracking-wider hover:bg-white transition-all shadow-lg shadow-yellow-500/20 active:scale-95 btn-glow">
                                            Approve Seller
                                        </button>
                                    @endif
                                </form>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="4" class="p-32 text-center">
                                <div class="flex flex-col items-center">
                                    <span class="text-6xl mb-6 grayscale opacity-30">👥</span>
                                    <p class="text-gray-500 italic font-medium">Samahani, hakuna muuzaji aliyepatikana kwa sasa.</p>
                                </div>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Footer Info -->
        <div class="mt-8 flex justify-between items-center text-[10px] text-gray-600 uppercase tracking-widest font-bold">
            <p>© 2026 GB HUB PLATFORM</p>
            <p>Admin Control Panel v2.0</p>
        </div>
    </div>

</body>
</html>
