<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>GB Hub | Premium Lifestyle Store</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css"/>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css"/>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;600;800&display=swap');
        body { font-family: 'Outfit', sans-serif; background-color: #0f172a; color: white; }

        .glass-card {
            background: rgba(255, 255, 255, 0.03);
            backdrop-filter: blur(15px);
            border: 1px solid rgba(255, 255, 255, 0.1);
            border-radius: 40px;
        }

        .swiper { width: 100%; height: 550px; }

        .img-container img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            border-radius: 30px;
            transition: all 0.5s ease;
        }

        .gradient-text {
            background: linear-gradient(to right, #818cf8, #c084fc);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        .custom-bullet .swiper-pagination-bullet {
            background: #6366f1;
            width: 12px; height: 12px;
        }
    </style>
</head>
<body class="overflow-x-hidden">

<!-- Navbar -->
    <nav class="container mx-auto p-8 flex justify-between items-center relative z-10">
        <h1 class="text-3xl font-extrabold tracking-tight">GB<span class="text-indigo-500">HUB</span></h1>
        <div class="flex items-center gap-6">
            <!-- Language Selector -->
            <select onchange="changeLanguage(this.value)" class="bg-transparent border border-gray-700 text-sm rounded-lg p-2 focus:ring-indigo-500 outline-none cursor-pointer">
                <option value="en" class="text-black">English</option>
                <option value="sw" class="text-black">Kiswahili</option>
            </select>

            <!-- Auth Links -->
            @if (Route::has('login'))
                <div class="flex items-center gap-4">
                    @auth
                        <a href="{{ url('/dashboard') }}" class="font-semibold text-gray-400 hover:text-white transition" data-en="Dashboard" data-sw="Dashibodi">Dashboard</a>
                    @else
                        <a href="{{ route('login') }}" class="font-semibold text-gray-400 hover:text-white transition" data-en="Login" data-sw="Ingia">Login</a>

                        @if (Route::has('register'))
                            <a href="{{ route('register') }}"
                               class="bg-indigo-600 hover:bg-indigo-700 px-8 py-3 rounded-2xl font-semibold transition-all shadow-lg shadow-indigo-500/20"
                               id="loginText"
                               data-en="Get Started"
                               data-sw="Anza Sasa">
                               Get Started
                            </a>
                        @endif
                    @endauth
                </div>
            @endif
        </div>
    </nav>

    <!-- Hero Slider -->
    <main class="container mx-auto px-6 py-4">
        <div class="swiper mySwiper">
            <div class="swiper-wrapper">

                <!-- Item 1: High-end Watch -->
                <div class="swiper-slide glass-card overflow-hidden">
                    <div class="grid md:grid-cols-2 h-full items-center p-8 md:p-16 gap-12">
                        <div class="space-y-6">
                            <span class="text-indigo-400 font-bold tracking-[0.2em] uppercase text-xs" data-en="New Arrival" data-sw="Mzigo Mpya">New Arrival</span>
                            <h2 class="text-6xl font-extrabold leading-tight animate__animated animate__fadeInDown" data-en="Timeless Elegance" data-sw="Saa za Kifahari">Timeless Elegance</h2>
                            <p class="text-gray-400 text-lg max-w-md animate__animated animate__fadeInUp animate__delay-1s" data-en="Discover our curated collection of luxury watches that define prestige." data-sw="Gundua mkusanyiko wetu wa saa za kifahari zinazokupa heshima unayostahili.">Discover our curated collection of luxury watches that define prestige.</p>
                            <div class="flex items-center gap-6 pt-4">
                                <button class="bg-white text-black px-10 py-4 rounded-2xl font-bold hover:scale-105 transition transform" data-en="Explore Store" data-sw="Fungua Duka">Explore Store</button>
                                <span class="text-2xl font-light opacity-50">Tsh 580k</span>
                            </div>
                        </div>
                        <div class="img-container h-full animate__animated animate__zoomIn">
                            <img src="https://images.unsplash.com/photo-1542496658-e33a6d0d50f6?q=80&w=2070" alt="Watch">
                        </div>
                    </div>
                </div>

                <!-- Item 2: High-end Camera -->
                <div class="swiper-slide glass-card overflow-hidden">
                    <div class="grid md:grid-cols-2 h-full items-center p-8 md:p-16 gap-12">
                        <div class="space-y-6">
                            <span class="text-indigo-400 font-bold tracking-[0.2em] uppercase text-xs" data-en="Photography" data-sw="Picha na Video">Photography</span>
                            <h2 class="text-6xl font-extrabold leading-tight" data-en="Capture the World" data-sw="Nasa Kila Tukio">Capture the World</h2>
                            <p class="text-gray-400 text-lg max-w-md" data-en="Professional grade cameras for those who see the world differently." data-sw="Kamera za kisasa kwa ajili ya wale wanaoona dunia katika mwanga wa tofauti.">Professional grade cameras for those who see the world differently.</p>
                            <div class="flex items-center gap-6 pt-4">
                                <button class="bg-white text-black px-10 py-4 rounded-2xl font-bold hover:scale-105 transition transform" data-en="Shop Now" data-sw="Nunua Sasa">Shop Now</button>
                                <span class="text-2xl font-light opacity-50">Tsh 3.2M</span>
                            </div>
                        </div>
                        <div class="img-container h-full">
                            <img src="https://images.unsplash.com/photo-1516035069371-29a1b244cc32?q=80&w=1638" alt="Camera">
                        </div>
                    </div>
                </div>

                <!-- Item 3: Luxury Interior -->
                <div class="swiper-slide glass-card overflow-hidden">
                    <div class="grid md:grid-cols-2 h-full items-center p-8 md:p-16 gap-12">
                        <div class="space-y-6">
                            <span class="text-indigo-400 font-bold tracking-[0.2em] uppercase text-xs" data-en="Dashboard Decor" data-sw="Vifaa vya Ndani">Dashboard Decor</span>
                            <h2 class="text-6xl font-extrabold leading-tight" data-en="Modern Spaces" data-sw="Nyumba ya Kisasa">Modern Spaces</h2>
                            <p class="text-gray-400 text-lg max-w-md" data-en="Transform your living space with our minimalist furniture collection." data-sw="Badilisha muonekano wa nyumba yako na samani zetu za kijanja.">Transform your living space with our minimalist furniture collection.</p>
                            <div class="flex items-center gap-6 pt-4">
                                <button class="bg-white text-black px-10 py-4 rounded-2xl font-bold hover:scale-105 transition transform" data-en="Get Inspired" data-sw="Pata Maujanja">Get Inspired</button>
                                <span class="text-2xl font-light opacity-50">Tsh 1.5M</span>
                            </div>
                        </div>
                        <div class="img-container h-full">
                            <img src="https://images.unsplash.com/photo-1586023492125-27b2c045efd7?q=80&w=2158" alt="Dashboard">
                        </div>
                    </div>
                </div>

            </div>
            <div class="swiper-pagination custom-bullet"></div>
        </div>
    </main>

    <script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>
    <script>
        var swiper = new Swiper(".mySwiper", {
            loop: true,
            effect: "creative",
            creativeEffect: {
                prev: { shadow: true, translate: ["-20%", 0, -1] },
                next: { translate: ["100%", 0, 0] },
            },
            speed: 800,
            autoplay: { delay: 6000 },
            pagination: { el: ".swiper-pagination", clickable: true },
        });

        function changeLanguage(lang) {
            const loginText = document.getElementById('loginText');
            loginText.innerText = (lang === 'en') ? 'Get Started' : 'Anza Sasa';

            document.querySelectorAll('[data-en]').forEach(el => {
                el.innerText = el.getAttribute(`data-${lang}`);
            });
        }
    </script>
</body>
</html>
