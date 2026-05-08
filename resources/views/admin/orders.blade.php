<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Orders | GB HUB</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;600;800&display=swap');
        body { font-family: 'Outfit', sans-serif; background-color: #020617; color: white; }
        .glass { background: rgba(255, 255, 255, 0.02); backdrop-filter: blur(12px); border: 1px solid rgba(255, 255, 255, 0.05); }
    </style>
</head>
<body class="p-8">
    <div class="max-w-7xl mx-auto">
        <!-- Header -->
        <div class="flex justify-between items-center mb-10">
            <div>
                <h1 class="text-3xl font-black text-indigo-500 italic">ORDERS & SALES</h1>
                <p class="text-gray-500">Manage all incoming orders and transactions</p>
            </div>
            <a href="{{ route('admin.dashboard') }}" class="glass px-6 py-2 rounded-full text-xs font-bold uppercase tracking-widest hover:bg-white/10 transition">
                ← Back to Dashboard
            </a>
        </div>

        <!-- Orders Table -->
        <div class="glass rounded-[40px] overflow-hidden shadow-2xl border border-white/10">
            <div class="overflow-x-auto">
                <table class="w-full text-left">
                    <thead class="bg-white/5 text-gray-400 text-[10px] tracking-[0.2em] uppercase">
                        <tr>
                            <th class="p-8">Order ID</th>
                            <th class="p-8">Customer</th>
                            <th class="p-8">Amount</th>
                            <th class="p-8">Status</th>
                            <th class="p-8">Date</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-white/5">
                        {{-- Hapa utaweka @forelse ya orders baadae --}}
                        <tr>
                            <td colspan="5" class="p-20 text-center">
                                <div class="opacity-30">
                                    <span class="text-5xl block mb-4">🛒</span>
                                    <p class="italic">No orders recorded yet.</p>
                                </div>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</body>
</html>
