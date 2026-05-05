<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register • Smart Sedentary System</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Poppins', sans-serif; }
        /* hide scrollbar tapi tetap bisa scroll */
        .scroll-hidden::-webkit-scrollbar { display: none; }
        .scroll-hidden { -ms-overflow-style: none; scrollbar-width: none; }
    </style>
</head>

<body class="min-h-screen bg-gradient-to-br from-[#3559d8] to-[#7d97ff] flex items-center justify-center p-6">

<div class="w-full max-w-5xl h-[640px] bg-white/10 backdrop-blur-xl shadow-2xl rounded-3xl overflow-hidden flex flex-col lg:flex-row">

    <!-- LEFT SIDE - FORM (satu form, scroll di area input) -->
    <div class="w-full lg:w-7/12 p-10 lg:p-14 flex flex-col bg-[#4a7cff]">

        <div class="text-center lg:text-left mb-8 shrink-0">
            <h1 class="text-4xl font-bold text-white">Create Account</h1>
            <p class="text-white/80 mt-2 text-lg">Join Smart Sedentary System</p>
        </div>

        @if (session('status'))
            <div class="mb-4 shrink-0 bg-green-100 text-green-700 text-sm rounded-2xl px-5 py-3 text-center">
                {{ session('status') }}
            </div>
        @endif

        @if ($errors->any())
            <div class="mb-4 shrink-0 bg-red-100 text-red-700 text-sm rounded-2xl px-5 py-3">
                <ul class="list-disc list-inside space-y-1">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <!-- SATU FORM UNTUK SEMUA FIELD + BUTTON -->
        <form method="POST" action="{{ route('register') }}" class="flex flex-col flex-1 min-h-0 max-w-md mx-auto lg:mx-0 w-full">
            @csrf

            <!-- Area scrollable untuk input fields -->
            <div class="flex-1 overflow-y-auto scroll-hidden pr-1 mb-6">
                <div class="space-y-5">

                    <!-- NAME -->
                    <div>
                        <label class="block text-white text-base font-medium mb-2">Name</label>
                        <input
                            type="text"
                            name="name"
                            value="{{ old('name') }}"
                            required
                            class="w-full h-12 rounded-2xl bg-white/90 px-6 text-gray-800 outline-none focus:ring-4 focus:ring-white/50 text-base"
                        >
                    </div>

                    <!-- EMAIL -->
                    <div>
                        <label class="block text-white text-base font-medium mb-2">Email</label>
                        <input
                            type="email"
                            name="email"
                            value="{{ old('email') }}"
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

                    <!-- CONFIRM PASSWORD -->
                    <div>
                        <label class="block text-white text-base font-medium mb-2">Confirm Password</label>
                        <input
                            type="password"
                            name="password_confirmation"
                            required
                            class="w-full h-12 rounded-2xl bg-white/90 px-6 text-gray-800 outline-none focus:ring-4 focus:ring-white/50 text-base"
                        >
                    </div>

                    <!-- DEVICE CODE -->
                    <div>
                        <label class="block text-white text-base font-medium mb-2">Device Code</label>
                        <input
                            type="text"
                            name="device_code"
                            value="{{ old('device_code') }}"
                            required
                            class="w-full h-12 rounded-2xl bg-white/90 px-6 text-gray-800 outline-none focus:ring-4 focus:ring-white/50 text-base"
                        >
                        <p class="text-sm text-white/70 mt-2">
                            Device code is provided during device purchase.
                        </p>
                    </div>

                </div>
            </div>

            <!-- BUTTON — bagian dari form yang sama -->
            <div class="shrink-0">
                <button
                    type="submit"
                    class="w-full h-12 rounded-2xl bg-white text-[#3559d8] font-semibold text-xl shadow-lg
                           hover:scale-105 active:scale-95 transition-all duration-300"
                >
                    Register
                </button>

                <p class="text-center mt-6 text-white/90">
                    Already have an account?
                    <a href="{{ route('login') }}" class="font-semibold text-white hover:underline">Login</a>
                </p>
            </div>

        </form>

    </div>

    <!-- RIGHT SIDE - MASKOT -->
    <div class="hidden lg:flex lg:w-5/12 bg-gradient-to-br from-[#3559d8] to-[#7d97ff] items-center justify-center p-12 relative">
        <img
            src="{{ asset('images/maskot_iot.png') }}"
            alt="Maskot"
            class="w-64 object-contain drop-shadow-2xl"
        >
    </div>

</div>

</body>
</html>