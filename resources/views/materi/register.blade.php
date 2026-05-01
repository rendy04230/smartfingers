@extends('layouts.app')

@section('content')
<div class="min-h-screen bg-gradient-to-br from-purple-50 via-pink-50 to-blue-50 flex items-center justify-center px-6 md:px-20 py-10">
    <div class="max-w-lg w-full bg-white rounded-3xl shadow-2xl p-8 md:p-12">
        
        <!-- Header -->
        <div class="text-center mb-10">
            <div class="w-24 h-24 bg-gradient-to-r from-purple-500 via-pink-500 to-blue-500 rounded-3xl flex items-center justify-center mx-auto mb-6 shadow-2xl">
                <span class="text-4xl">🎓</span>
            </div>
            <h1 class="text-3xl md:text-4xl font-bold bg-gradient-to-r from-gray-800 via-gray-700 to-gray-600 bg-clip-text text-transparent mb-3">
                Mulai Belajar
            </h1>
            <p class="text-lg text-gray-600 max-w-md mx-auto">
                Isi data kamu dulu ya, biar progress belajarmu tersimpan!
            </p>
        </div>

        <!-- Form -->
        <form action="/materi/dashboard" method="POST" class="space-y-6">
            @csrf
            
            <!-- Nama Lengkap -->
            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-3">
                    👤 Nama Lengkap
                </label>
                <input type="text" 
                       name="nama" 
                       required 
                       placeholder="Masukkan nama lengkap kamu"
                       class="w-full bg-gray-50 border-2 border-gray-200 rounded-2xl px-5 py-4 focus:ring-3 focus:ring-blue-200 focus:border-blue-400 transition-all duration-300 text-lg placeholder-gray-400 @error('nama') border-red-300 @enderror"
                       value="{{ old('nama') }}">
                @error('nama')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <!-- Kelas/Semester Combobox -->
            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-3">
                    🏫 Kelas / Semester
                </label>
                <div class="relative">
                    <select name="kelas" required 
                        class="w-full bg-gray-50 border-2 border-gray-200 rounded-2xl px-5 py-4 pr-12 focus:ring-3 focus:ring-blue-200 focus:border-blue-400 transition-all duration-300 text-lg appearance-none @error('kelas') border-red-300 @enderror">
                        <option value="" disabled selected>Pilih kelas/semester kamu</option>
                        <option value="X IPA 1" {{ old('kelas') == 'X IPA 1' ? 'selected' : '' }}>X IPA 1</option>
                        <option value="X IPA 2" {{ old('kelas') == 'X IPA 2' ? 'selected' : '' }}>X IPA 2</option>
                        <option value="X IPS 1" {{ old('kelas') == 'X IPS 1' ? 'selected' : '' }}>X IPS 1</option>
                        <option value="X IPS 2" {{ old('kelas') == 'X IPS 2' ? 'selected' : '' }}>X IPS 2</option>
                        <option value="XI IPA 1" {{ old('kelas') == 'XI IPA 1' ? 'selected' : '' }}>XI IPA 1</option>
                        <option value="XI IPA 2" {{ old('kelas') == 'XI IPA 2' ? 'selected' : '' }}>XI IPA 2</option>
                        <option value="XI IPS 1" {{ old('kelas') == 'XI IPS 1' ? 'selected' : '' }}>XI IPS 1</option>
                        <option value="XI IPS 2" {{ old('kelas') == 'XI IPS 2' ? 'selected' : '' }}>XI IPS 2</option>
                        <option value="XII IPA 1" {{ old('kelas') == 'XII IPA 1' ? 'selected' : '' }}>XII IPA 1</option>
                        <option value="XII IPA 2" {{ old('kelas') == 'XII IPA 2' ? 'selected' : '' }}>XII IPA 2</option>
                        <option value="XII IPS 1" {{ old('kelas') == 'XII IPS 1' ? 'selected' : '' }}>XII IPS 1</option>
                        <option value="XII IPS 2" {{ old('kelas') == 'XII IPS 2' ? 'selected' : '' }}>XII IPS 2</option>
                    </select>
                    <div class="pointer-events-none absolute inset-y-0 right-0 flex items-center px-4 text-gray-400">
                        <svg class="fill-current h-6 w-6" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20">
                            <path d="M9.293 12.95l.707.707L15.657 8l-1.414-1.414L10 10.828 5.757 6.586 4.343 8z"/>
                        </svg>
                    </div>
                </div>
                @error('kelas')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <!-- Mulai Belajar Button -->
            <button type="submit"
                class="w-full bg-gradient-to-r from-purple-600 via-pink-600 to-blue-600 hover:from-purple-700 hover:via-pink-700 hover:to-blue-700 text-white font-bold py-5 px-6 rounded-2xl shadow-xl hover:shadow-2xl transform hover:-translate-y-1 transition-all duration-300 text-lg flex items-center justify-center space-x-3 group">
                <span>🚀 Mulai Belajar Sekarang</span>
                <svg class="w-6 h-6 group-hover:translate-x-1 transition-transform duration-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7l5 5m0 0l-5 5m5-5H6"></path>
                </svg>
            </button>
        </form>

        <!-- Back link -->
        <div class="mt-8 pt-6 border-t border-gray-100 text-center">
            <a href="/" class="text-sm text-gray-500 hover:text-purple-600 font-medium flex items-center justify-center space-x-1 group">
                <svg class="w-4 h-4 group-hover:-translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path>
                </svg>
                <span>Kembali ke Beranda</span>
            </a>
        </div>
    </div>
</div>
@endsection