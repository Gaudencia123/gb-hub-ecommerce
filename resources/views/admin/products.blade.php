<div class="grid grid-cols-1 md:grid-cols-3 lg:grid-cols-4 gap-6">
    <!-- Button ya kuongeza bidhaa mpya -->
    <a href="#" class="glass p-6 rounded-[32px] border border-dashed border-white/20 flex flex-col items-center justify-center min-h-[300px] text-center hover:bg-white/5 transition group">
        <span class="text-4xl mb-4 group-hover:scale-110 transition">➕</span>
        <p class="text-gray-400 font-bold uppercase text-[10px] tracking-widest">Add New Product</p>
    </a>

    <!-- Loop ya Bidhaa Halisi -->
    @forelse($products as $product)
        <div class="glass p-2 rounded-[32px] overflow-hidden hover:border-indigo-500/50 transition duration-500 group">
            <div class="h-48 bg-white/5 rounded-[28px] mb-4 overflow-hidden">
                @if($product->image)
                    <img src="{{ asset('storage/' . $product->image) }}" class="w-full h-full object-cover">
                @else
                    <div class="w-full h-full flex items-center justify-center text-gray-700 font-bold">NO IMAGE</div>
                @endif
            </div>
            <div class="p-4">
                <div class="flex justify-between items-start mb-2">
                    <h3 class="font-bold text-lg truncate">{{ $product->name }}</h3>
                    <span class="bg-indigo-500/10 text-indigo-400 text-[10px] px-2 py-1 rounded-md uppercase">{{ $product->category }}</span>
                </div>
                <p class="text-indigo-400 font-black text-xl mb-4">{{ number_format($product->price) }} <span class="text-[10px]">TZS</span></p>

                <div class="flex gap-2">
                    <button class="flex-1 bg-white/5 hover:bg-indigo-600 p-2 rounded-xl text-xs font-bold transition">Edit</button>
                    <button class="bg-red-500/10 hover:bg-red-500 p-2 rounded-xl text-xs transition">🗑️</button>
                </div>
            </div>
        </div>
    @empty
        <!-- Hii itaonekana kama hakuna bidhaa kabisa -->
        <div class="col-span-full py-20 text-center">
            <p class="text-gray-500 italic text-sm">No products found in the catalog.</p>
        </div>
    @endforelse
</div>
