<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Product Catalog | GB HUB</title>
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
                <h1 class="text-3xl font-black text-indigo-500 italic uppercase">Product Catalog</h1>
                <p class="text-gray-500">Manage all items available in the store</p>
            </div>
            <div class="flex gap-4">
                <a href="{{ route('admin.dashboard') }}" class="glass px-6 py-2 rounded-full text-xs font-bold uppercase tracking-widest hover:bg-white/10 transition">
                    ← Dashboard
                </a>
            </div>
        </div>

        <!-- Products Grid Placeholder -->
        <div class="grid grid-cols-1 md:grid-cols-3 lg:grid-cols-4 gap-6">
            <div class="glass p-6 rounded-[32px] border border-dashed border-white/20 flex flex-col items-center justify-center min-h-[300px] text-center">
                <span class="text-4xl mb-4">➕</span>
                <p class="text-gray-400 font-bold uppercase text-[10px] tracking-widest">Add New Product</p>
            </div>

            {{-- Baadae utatumia @foreach($products as $product) hapa --}}
            <div class="glass p-2 rounded-[32px] overflow-hidden">
                <div class="h-48 bg-white/5 rounded-[28px] mb-4"></div>
                <div class="p-4">
                    <h3 class="font-bold">Sample Product</h3>
                    <p class="text-indigo-400 text-sm">0.00 TZS</p>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
