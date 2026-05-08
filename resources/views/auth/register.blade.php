<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sign Up | GB Hub</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css"/>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;600;800&display=swap');

        body {
            font-family: 'Outfit', sans-serif;
            background-color: #0f172a;
            color: white;
            overflow-x: hidden;
        }

        /* Moving Background Shapes */
        .blob {
            position: absolute;
            width: 500px;
            height: 500px;
            background: linear-gradient(180deg, rgba(79, 70, 229, 0.15) 0%, rgba(124, 58, 237, 0.15) 100%);
            filter: blur(80px);
            border-radius: 50%;
            z-index: -1;
            animation: move 25s infinite alternate;
        }

        @keyframes move {
            from { transform: translate(-10%, -10%); }
            to { transform: translate(20%, 20%); }
        }

        .glass-effect {
            background: rgba(255, 255, 255, 0.03);
            backdrop-filter: blur(25px);
            border: 1px solid rgba(255, 255, 255, 0.1);
            box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.5);
        }

        input:focus, select:focus {
            border-color: #6366f1 !important;
            box-shadow: 0 0 15px rgba(99, 102, 241, 0.3);
            transform: translateY(-2px);
            transition: all 0.3s ease;
        }
    </style>
</head>
<body class="flex items-center justify-center min-h-screen p-6 relative">

    <!-- Background Animations -->
    <div class="blob" style="top: -10%; left: -10%;"></div>
    <div class="blob" style="bottom: -10%; right: -10%; animation-delay: -5s;"></div>

    <div class="w-full max-w-xl glass-effect p-8 md:p-12 rounded-[40px] animate__animated animate__zoomIn">
        <div class="mb-8 text-center">
            <!-- Icon yenye Animation -->
            <div class="inline-flex p-4 bg-indigo-600/20 rounded-full mb-4 animate__animated animate__bounceInDown">
                <svg class="w-10 h-10 text-indigo-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                </svg>
            </div>
            <h1 class="text-4xl font-extrabold tracking-tight">Create Account</h1>
            <p class="text-gray-400 mt-2">Join GB Hub for a premium shopping experience.</p>
        </div>

        @if ($errors->any())
            <div class="mb-4 p-4 bg-red-500/20 border border-red-500 text-red-200 rounded-xl text-sm animate__animated animate__headShake">
                @foreach ($errors->all() as $error)
                    <p>• {{ $error }}</p>
                @endforeach
            </div>
        @endif

        <form method="POST" action="{{ route('register') }}" class="space-y-4">
            @csrf

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div class="animate__animated animate__fadeInLeft" style="animation-delay: 0.1s;">
                    <label class="text-sm font-medium text-gray-400">Full Name</label>
                    <input type="text" name="name" value="{{ old('name') }}" required class="w-full mt-1 p-3 bg-white/5 border border-white/10 rounded-xl text-white outline-none">
                </div>
                <div class="animate__animated animate__fadeInRight" style="animation-delay: 0.1s;">
                    <label class="text-sm font-medium text-gray-400">Email</label>
                    <input type="email" name="email" value="{{ old('email') }}" required class="w-full mt-1 p-3 bg-white/5 border border-white/10 rounded-xl text-white outline-none">
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div class="animate__animated animate__fadeInLeft" style="animation-delay: 0.2s;">
                    <label class="text-sm font-medium text-gray-400">Phone Number</label>
                    <input type="tel" name="phone" value="{{ old('phone') }}" placeholder="07XXXXXXXX" required class="w-full mt-1 p-3 bg-white/5 border border-white/10 rounded-xl text-white outline-none">
                </div>
                <div class="animate__animated animate__fadeInRight" style="animation-delay: 0.2s;">
                    <label class="text-sm font-medium text-gray-400">Physical Address</label>
                    <input type="text" name="address" value="{{ old('address') }}" placeholder="Kinondoni, DSM" required class="w-full mt-1 p-3 bg-white/5 border border-white/10 rounded-xl text-white outline-none">
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div class="animate__animated animate__fadeInLeft" style="animation-delay: 0.3s;">
                    <label class="text-sm font-medium text-gray-400">Password</label>
                    <input type="password" name="password" required class="w-full mt-1 p-3 bg-white/5 border border-white/10 rounded-xl text-white outline-none">
                </div>
                <div class="animate__animated animate__fadeInRight" style="animation-delay: 0.3s;">
                    <label class="text-sm font-medium text-gray-400">Confirm Password</label>
                    <input type="password" name="password_confirmation" required class="w-full mt-1 p-3 bg-white/5 border border-white/10 rounded-xl text-white outline-none">
                </div>
            </div>

            <div class="mt-4 animate__animated animate__fadeInUp" style="animation-delay: 0.4s;">
                <label class="text-sm font-medium text-gray-400">I want to join as:</label>
                <select name="role" required class="w-full mt-1 p-3 bg-white/5 border border-white/10 rounded-xl text-white focus:ring-2 focus:ring-indigo-500 outline-none cursor-pointer appearance-none">
                    <option value="customer" class="text-black">Customer</option>
                    <option value="seller" class="text-black">Seller</option>

                </select>
            </div>

            <button type="submit" class="w-full bg-indigo-600 hover:bg-indigo-700 text-white font-bold py-4 rounded-2xl shadow-xl transition-all transform hover:scale-[1.02] active:scale-[0.98] mt-6 animate__animated animate__pulse animate__infinite animate__slow">
                Register Now
            </button>
        </form>

        <p class="text-center mt-6 text-gray-400 animate__animated animate__fadeIn" style="animation-delay: 0.6s;">
            Already have an account? <a href="{{ route('login') }}" class="text-indigo-400 font-bold hover:underline">Login</a>
        </p>
    </div>

</body>
</html>
