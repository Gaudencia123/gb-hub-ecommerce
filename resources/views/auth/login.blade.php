<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login | GB Hub</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css"/>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css"/>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;600;800&display=swap');
        body { font-family: 'Outfit', sans-serif; background-color: #0f172a; color: white; }
        .glass-effect {
            background: rgba(255, 255, 255, 0.03);
            backdrop-filter: blur(20px);
            border: 1px solid rgba(255, 255, 255, 0.1);
            border-radius: 40px;
        }
        .swiper-slide img { width: 100%; height: 100vh; object-fit: cover; }
    </style>
</head>
<body class="h-screen overflow-hidden">

    <div class="flex h-full flex-col lg:flex-row">

        <!-- UPANDE WA KUSHOTO: Moving Pictures -->
        <div class="hidden lg:block lg:w-1/2 relative h-full">
            <div class="swiper mySwiper h-full">
                <div class="swiper-wrapper">
                    <div class="swiper-slide relative">
                        <img src="https://images.unsplash.com/photo-1441984904996-e0b6ba687e04?q=80&w=2070">
                        <div class="absolute inset-0 bg-indigo-900/40 flex items-center p-20">
                            <h2 class="text-5xl font-extrabold leading-tight" data-en="Welcome Back to Excellence" data-sw="Karibu Tena Kwenye Ubora">Welcome Back to Excellence</h2>
                        </div>
                    </div>
                    <div class="swiper-slide relative">
                        <img src="https://images.unsplash.com/photo-1491336477066-31156b5e4f35?q=80&w=2070">
                        <div class="absolute inset-0 bg-black/50 flex items-center p-20">
                            <h2 class="text-5xl font-extrabold leading-tight" data-en="Your Style, Your Hub" data-sw="Mtindo Wako, Hub Yako">Your Style, Your Hub</h2>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Language Switcher juu ya picha -->
            <div class="absolute top-8 left-8 z-50">
                <select onchange="changeLanguage(this.value)" class="bg-black/20 backdrop-blur-md border border-white/20 text-white text-sm rounded-xl p-2 outline-none cursor-pointer hover:bg-black/40 transition">
                    <option value="en">English</option>
                    <option value="sw">Kiswahili</option>
                </select>
            </div>
        </div>

        <!-- UPANDE WA KULIA: Login Form (Stable) -->
        <div class="w-full lg:w-1/2 flex items-center justify-center p-6 md:p-12 bg-[#0f172a]">
            <div class="w-full max-w-md glass-effect p-8 md:p-12 animate__animated animate__fadeInRight">

                <div class="mb-10 text-center lg:text-left">
                    <h1 class="text-4xl font-extrabold tracking-tight" data-en="Member Login" data-sw="Ingia Akauntini">Member Login</h1>
                    <p class="text-gray-400 mt-2" data-en="Enter your details to access your dashboard." data-sw="Ingiza taarifa zako kufungua dashibodi yako.">Enter your details to access your dashboard.</p>
                </div>

                <form method="POST" action="{{ route('login') }}" class="space-y-6">
                    @csrf

                    <!-- Email -->
                    <div>
                        <label class="text-sm font-medium text-gray-300">Email</label>
                        <input type="email" name="email" :value="old('email')" required autofocus class="w-full mt-2 p-4 bg-white/5 border border-white/10 rounded-2xl text-white focus:ring-2 focus:ring-indigo-500 outline-none transition" placeholder="example@gbhub.com">
                    </div>

                    <!-- Password -->
                    <div>
                        <div class="flex justify-between items-center">
                            <label class="text-sm font-medium text-gray-300" data-en="Password" data-sw="Neno la Siri">Password</label>
                            @if (Route::has('password.request'))
                                <a href="{{ route('password.request') }}" class="text-xs text-indigo-400 hover:underline" data-en="Forgot Password?" data-sw="Umesahau Nywila?">Forgot Password?</a>
                            @endif
                        </div>
                        <input type="password" name="password" required class="w-full mt-2 p-4 bg-white/5 border border-white/10 rounded-2xl text-white focus:ring-2 focus:ring-indigo-500 outline-none transition">
                    </div>

                    <!-- Remember Me -->
                    <div class="flex items-center">
                        <input id="remember_me" type="checkbox" class="rounded bg-white/5 border-white/10 text-indigo-600 focus:ring-indigo-500" name="remember">
                        <span class="ml-2 text-sm text-gray-400" data-en="Remember me" data-sw="Nikumbuke">Remember me</span>
                    </div>

                    <button type="submit" class="w-full bg-indigo-600 hover:bg-indigo-700 text-white font-bold py-4 rounded-2xl shadow-xl shadow-indigo-500/20 transition-all transform hover:scale-[1.01]" data-en="Sign In" data-sw="Ingia Sasa">
                        Sign In
                    </button>
                </form>

                <p class="text-center mt-8 text-gray-400">
                    <span data-en="New to GB Hub?" data-sw="Mgeni kwenye GB Hub?">New to GB Hub?</span>
                    <a href="{{ route('register') }}" class="text-indigo-400 font-bold ml-1 hover:underline" data-en="Create Account" data-sw="Jisajili Hapa">Create Account</a>
                </p>
            </div>
        </div>
    </div>

    <!-- SCRIPTS -->
    <script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>
    <script>
        // Swiper initialization (Moving Pictures)
        var swiper = new Swiper(".mySwiper", {
            effect: "fade",
            loop: true,
            autoplay: {
                delay: 5000,
                disableOnInteraction: false,
            },
            speed: 1500,
        });

        // Function ya kubadili Lugha (English/Swahili)
        function changeLanguage(lang) {
            document.querySelectorAll('[data-en]').forEach(el => {
                el.innerText = el.getAttribute(`data-${lang}`);
            });
        }
    </script>
</body>
</html>
