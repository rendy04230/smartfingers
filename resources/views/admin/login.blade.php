@extends('layouts.app')

@section('content')

<div class="min-h-screen flex items-center justify-center px-4 sm:px-6 bg-gray-100 relative overflow-hidden">

    <!-- Background Blur -->
    <div class="absolute w-[280px] sm:w-[500px] h-[280px] sm:h-[500px] bg-blue-500/20 rounded-full blur-3xl -top-20 -left-20"></div>
    <div class="absolute w-[220px] sm:w-[400px] h-[220px] sm:h-[400px] bg-blue-300/20 rounded-full blur-3xl bottom-0 right-0"></div>

    <!-- Card Wrapper -->
    <div class="relative z-10 w-full max-w-md">

        <!-- Gradient Border -->
        <div class="p-[1px] rounded-3xl bg-gradient-to-br from-blue-500/30 via-transparent to-blue-300/30">

            <!-- Card -->
            <div class="bg-white/80 backdrop-blur-2xl rounded-3xl
                        p-6 sm:p-8
                        shadow-[0_20px_60px_rgba(0,0,0,0.15)]
                        border border-white/40
                        transition-all duration-300
                        hover:shadow-[0_30px_80px_rgba(37,99,235,0.25)]
                        hover:-translate-y-1">

                <!-- Glow (dibikin lebih kecil & aman) -->
                <div class="absolute -top-6 -right-6 w-20 h-20 sm:w-28 sm:h-28 bg-blue-400/30 rounded-full blur-2xl"></div>
                <div class="absolute -bottom-6 -left-6 w-20 h-20 sm:w-28 sm:h-28 bg-blue-300/20 rounded-full blur-2xl"></div>

                <!-- Title -->
                <div class="text-center mb-6">
                    <h1 class="text-xl sm:text-2xl font-bold text-blue-600">
                        🖐️ SMART FINGERS
                    </h1>
                    <p class="text-gray-500 text-sm mt-1">Admin Login</p>
                </div>

                <!-- Error -->
                @if ($errors->any())
                    <div class="mb-4 text-red-500 text-sm text-center">
                        {{ $errors->first() }}
                    </div>
                @endif

                <!-- Form -->
                <form method="POST" action="{{ route('admin.login') }}">
                    @csrf

                    <!-- ID -->
                    <div class="mb-4">
                        <label class="text-sm text-gray-600">ID Admin</label>
                        <input type="text" name="admin_id"
                            class="w-full mt-1 px-4 py-3 rounded-xl border border-gray-200
                                   focus:outline-none focus:ring-2 focus:ring-blue-500 text-sm sm:text-base"
                            placeholder="Masukkan ID Admin" required>
                    </div>

                    <!-- Password -->
                    <div class="mb-5">
                        <label class="text-sm text-gray-600">Password</label>
                        <input type="password" name="password"
                            class="w-full mt-1 px-4 py-3 rounded-xl border border-gray-200
                                   focus:outline-none focus:ring-2 focus:ring-blue-500 text-sm sm:text-base"
                            placeholder="Masukkan Password" required>
                    </div>

                    <!-- Button -->
                    <button type="submit"
                        class="w-full bg-blue-600 text-white py-3 rounded-xl font-semibold relative overflow-hidden
                               transition-all duration-300
                               hover:bg-blue-700 hover:shadow-[0_0_20px_rgba(37,99,235,0.5)]
                               hover:-translate-y-0.5 active:scale-95">

                        <span class="relative z-10">Login</span>

                        <!-- Glow -->
                        <span class="absolute inset-0 bg-white/10 opacity-0 hover:opacity-100 transition"></span>
                    </button>
                </form>

                <!-- Back -->
                <div class="text-center mt-5">
                    <a href="/" class="text-sm text-gray-500 hover:text-blue-600">
                        ← Kembali ke Beranda
                    </a>
                </div>

            </div>
        </div>

    </div>

</div>
@endsection