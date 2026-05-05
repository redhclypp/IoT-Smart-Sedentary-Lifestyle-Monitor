<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Login • Smart Sedentary System</title>

    <script src="https://cdn.tailwindcss.com"></script>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <style>
        body{
            font-family: 'Poppins', sans-serif;
        }
    </style>
</head>

<body class="min-h-screen bg-gradient-to-br from-[#3559d8] to-[#7d97ff] flex items-center justify-center p-6">

<div class="w-full max-w-4xl bg-white/10 backdrop-blur-xl shadow-2xl rounded-3xl overflow-hidden flex flex-col lg:flex-row">

    <!-- LEFT SIDE - MASKOT -->
    <div class="hidden lg:flex lg:w-5/12 bg-white/10 items-center justify-center p-12">
        <img 
            src="{{ asset('images/maskot_iot.png') }}" 
            alt="Maskot"
            class="w-64 object-contain drop-shadow-2xl"
        >
    </div>

    <!-- RIGHT SIDE - FORM -->
    <div class="w-full lg:w-7/12 p-10 lg:p-14">

        <div class="text-center mb-10">
            <h1 class="text-4xl font-bold text-white">Welcome Back</h1>
            <p class="text-white/80 mt-2 text-lg">Login to your account</p>
        </div>

        <form method="POST" action="{{ route('login') }}" class="max-w-md mx-auto">
            @csrf

            <div class="space-y-7">
                <!-- EMAIL -->
                <div>
                    <label class="block text-white text-base font-medium mb-2">Email</label>
                    <input 
                        type="email"
                        name="email"
                        required
                        class="w-full h-12 rounded-2xl bg-white/90 px-6 text-gray-800 outline-none focus:ring-4 focus:ring-white/50 text-base"
                    >
                </div>

                <!-- PASSWORD -->
                <div>
                    <label class="block text-white text-base font-medium mb-2">Password</label>
                    <input 
                        type="password"
                        name="password"
                        required
                        class="w-full h-12 rounded-2xl bg-white/90 px-6 text-gray-800 outline-none focus:ring-4 focus:ring-white/50 text-base"
                    >
                </div>

                <!-- REMEMBER ME -->
                <div class="flex items-center gap-2">
                    <input type="checkbox" name="remember" class="w-4 h-4 accent-white">
                    <span class="text-white text-base">Remember me</span>
                </div>

                <!-- LOGIN BUTTON -->
                <button 
                    type="submit"
                    class="w-full h-12 rounded-2xl bg-white text-[#3559d8] font-semibold text-xl shadow-lg hover:scale-105 transition duration-300"
                >
                    Login
                </button>
            </div>
        </form>

        <p class="text-center mt-10 text-white/90">
            Don't have an account? 
            <a href="{{ route('register') }}" class="font-semibold text-white hover:underline">Register</a>
        </p>

    </div>
</div>

</body>
</html>