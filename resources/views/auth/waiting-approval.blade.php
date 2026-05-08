<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Account Pending | GB Hub</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;600;800&display=swap');
        body { font-family: 'Outfit', sans-serif; background-color: #0f172a; color: white; }
    </style>
</head>
<body class="h-screen flex items-center justify-center p-6">
    <div class="max-w-md w-full bg-white/5 border border-white/10 p-10 rounded-[40px] text-center backdrop-blur-xl">
        <div class="mb-6 inline-flex p-4 bg-yellow-500/20 rounded-full">
            <svg class="w-12 h-12 text-yellow-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
            </svg>
        </div>
        <h1 class="text-3xl font-extrabold mb-4">Ombi Lako Linapitiwa</h1>
        <p class="text-gray-400 mb-8">
            Asante kwa kujiunga kama Muuzaji! Akaunti yako kwa sasa inasubiri kuhakikiwa na Admin. Utapata taarifa pindi itakapokuwa tayari.
        </p>
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="w-full bg-indigo-600 hover:bg-indigo-700 text-white font-bold py-3 rounded-2xl transition">
                Rudi Nyumbani
            </button>
        </form>
    </div>
</body>
</html>
