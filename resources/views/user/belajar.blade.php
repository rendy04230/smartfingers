@extends('layouts.app')

@section('content')
<div class="min-h-screen bg-gray-100 px-6 md:px-20 py-10">
    <!-- Profile Header -->
    <div class="bg-gradient-to-r from-purple-500 via-pink-500 to-blue-500 text-white p-6 md:p-8 rounded-3xl mb-8 shadow-2xl">
        <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">
            <div class="flex items-center space-x-4">
                <div class="w-16 h-16 bg-white bg-opacity-20 rounded-2xl flex items-center justify-center">
                    <span class="text-2xl">👤</span>
                </div>
                <div>
                    <h2 class="text-2xl md:text-3xl font-bold">Halo, {{ session('nama') ?? 'Pelajar' }}!</h2>
                    <p class="text-lg opacity-90">Kelas: <span class="font-semibold bg-white bg-opacity-20 px-3 py-1 rounded-full">{{ session('kelas') ?? '' }}</span></p>
                </div>
            </div>
            <a href="/materi/register" class="bg-white bg-opacity-20 hover:bg-opacity-30 px-6 py-3 rounded-xl font-semibold flex items-center space-x-2 transition-all duration-300">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 5v.01M12 12v.01M12 19v.01M12 6a1 1 0 110-2 1 1 0 010 2zm0 7a1 1 0 110-2 1 1 0 010 2zm0 7a1 1 0 110-2 1 1 0 010 2z"></path>
                </svg>
                <span>Login</span>
            </a>
        </div>
    </div>

    <!-- HEADER -->
    <div class="flex justify-between items-center mb-10">
        <h1 class="text-3xl md:text-4xl font-bold text-gray-800">
            📚 Mulai Belajar
        </h1>
    </div>

    <!-- PROGRESS -->
    <div class="mb-10">
        <p class="text-sm text-gray-500 mb-2">Progress Belajar {{ session('kelas') }}</p>
        <div class="w-full bg-gray-200 rounded-full h-3">
            <div class="bg-gradient-to-r from-purple-500 to-blue-500 h-3 rounded-full w-[20%] shadow-md"></div>
        </div>
    </div>

    <!-- LIST MATERI -->
    <div class="grid md:grid-cols-3 gap-6">
        <a href="/materi/prologue" class="group bg-white p-6 rounded-3xl shadow-lg hover:shadow-2xl transition-all duration-300 hover:-translate-y-2 border-2 border-transparent hover:border-purple-200">
            <div class="text-4xl mb-4 group-hover:scale-110 transition-transform">📘</div>
            <h3 class="font-bold text-xl mb-2 text-gray-800">Prologue</h3>
            <p class="text-sm text-gray-500 mb-4">Warming Up</p>
            <div class="text-purple-600 font-semibold text-lg group-hover:underline flex items-center space-x-2">
                Mulai →
                <svg class="w-5 h-5 group-hover:translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"></path>
                </svg>
            </div>
        </a>

        <!-- Unit lainnya sama seperti sebelumnya... -->
        <!-- Copy paste dari kode sebelumnya -->
    </div>
</div>
@endsection