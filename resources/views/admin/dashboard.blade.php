@extends('admin.adminlayout')

@section('title', 'Dashboard Admin')

@section('content')
    {{-- Header --}}
    <div class="mb-8">
        <h1 class="text-3xl font-bold text-gray-800 mb-2">Dashboard Admin</h1>
        <p class="text-gray-500">Selamat datang di panel admin galeri sekolah</p>
    </div>

    {{-- Statistik Cards --}}
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
        {{-- Kategori Card --}}
        <div class="bg-gradient-to-br from-blue-500 to-blue-600 rounded-2xl shadow-lg p-6 text-white transform hover:scale-105 transition duration-300">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-blue-100 text-sm font-medium">Total Kategori</p>
                    <h3 class="text-3xl font-bold mt-2">{{ $totalKategori }}</h3>
                </div>
                <div class="bg-white/20 p-3 rounded-xl">
                    <i class="bi bi-folder text-2xl"></i>
                </div>
            </div>
            <div class="mt-4 flex items-center text-blue-100 text-sm">
                <i class="bi bi-arrow-up-right mr-1"></i>
                <span>Kelola kategori</span>
            </div>
        </div>

        {{-- Galeri Card --}}
        <div class="bg-gradient-to-br from-green-500 to-green-600 rounded-2xl shadow-lg p-6 text-white transform hover:scale-105 transition duration-300">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-green-100 text-sm font-medium">Total Galeri</p>
                    <h3 class="text-3xl font-bold mt-2">{{ $totalGaleri }}</h3>
                </div>
                <div class="bg-white/20 p-3 rounded-xl">
                    <i class="bi bi-images text-2xl"></i>
                </div>
            </div>
            <div class="mt-4 flex items-center text-green-100 text-sm">
                <i class="bi bi-arrow-up-right mr-1"></i>
                <span>Kelola galeri</span>
            </div>
        </div>

        {{-- Postingan Card --}}
        <div class="bg-gradient-to-br from-purple-500 to-purple-600 rounded-2xl shadow-lg p-6 text-white transform hover:scale-105 transition duration-300">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-purple-100 text-sm font-medium">Total Postingan</p>
                    <h3 class="text-3xl font-bold mt-2">{{ $totalPost }}</h3>
                </div>
                <div class="bg-white/20 p-3 rounded-xl">
                    <i class="bi bi-file-text text-2xl"></i>
                </div>
            </div>
            <div class="mt-4 flex items-center text-purple-100 text-sm">
                <i class="bi bi-arrow-up-right mr-1"></i>
                <span>Kelola postingan</span>
            </div>
        </div>

        {{-- Foto Card --}}
        <div class="bg-gradient-to-br from-orange-500 to-orange-600 rounded-2xl shadow-lg p-6 text-white transform hover:scale-105 transition duration-300">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-orange-100 text-sm font-medium">Total Foto</p>
                    <h3 class="text-3xl font-bold mt-2">{{ $totalFoto }}</h3>
                </div>
                <div class="bg-white/20 p-3 rounded-xl">
                    <i class="bi bi-collection text-2xl"></i>
                </div>
            </div>
            <div class="mt-4 flex items-center text-orange-100 text-sm">
                <i class="bi bi-arrow-up-right mr-1"></i>
                <span>Kelola foto</span>
            </div>
        </div>
    </div>

    {{-- Quick Actions --}}
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-8 mb-8">
        {{-- Welcome Card --}}
        <div class="bg-white rounded-2xl shadow-lg p-8 border border-gray-100">
            <div class="flex items-center mb-6">
                <div class="bg-blue-100 p-3 rounded-xl mr-4">
                    <i class="bi bi-person-circle text-2xl text-blue-600"></i>
                </div>
                <div>
                    <h3 class="text-xl font-bold text-gray-800">Halo, {{ $petugas->username }}! 👋</h3>
                    <p class="text-gray-500">Selamat datang kembali di dashboard</p>
                </div>
            </div>
            <p class="text-gray-600 mb-6 leading-relaxed">
                Anda dapat mengelola semua konten website galeri sekolah melalui panel admin ini. 
                Mulai dari kategori, galeri foto, hingga postingan artikel.
            </p>
            <div class="flex space-x-4">
                <a href="{{ route('admin.kategori.index') }}" 
                   class="flex-1 bg-blue-600 hover:bg-blue-700 text-white text-center py-3 px-4 rounded-xl font-medium transition duration-300 shadow hover:shadow-md">
                    Kelola Kategori
                </a>
                <a href="{{ route('admin.galeri.index') }}" 
                   class="flex-1 bg-green-600 hover:bg-green-700 text-white text-center py-3 px-4 rounded-xl font-medium transition duration-300 shadow hover:shadow-md">
                    Kelola Galeri
                </a>
            </div>
        </div>

        {{-- Quick Stats --}}
        <div class="bg-white rounded-2xl shadow-lg p-8 border border-gray-100">
            <h3 class="text-xl font-bold text-gray-800 mb-6">Aksi Cepat</h3>
            <div class="space-y-4">
                <a href="{{ route('admin.posts.create') }}" 
                   class="flex items-center p-4 bg-gray-50 hover:bg-blue-50 rounded-xl transition duration-300 group">
                    <div class="bg-blue-100 p-3 rounded-lg mr-4 group-hover:bg-blue-200 transition">
                        <i class="bi bi-plus-circle text-blue-600"></i>
                    </div>
                    <div>
                        <h4 class="font-medium text-gray-800">Buat Postingan Baru</h4>
                        <p class="text-sm text-gray-500">Tulis artikel atau berita terbaru</p>
                    </div>
                </a>

                <a href="{{ route('admin.galeri.create') }}" 
                   class="flex items-center p-4 bg-gray-50 hover:bg-green-50 rounded-xl transition duration-300 group">
                    <div class="bg-green-100 p-3 rounded-lg mr-4 group-hover:bg-green-200 transition">
                        <i class="bi bi-images text-green-600"></i>
                    </div>
                    <div>
                        <h4 class="font-medium text-gray-800">Buat Galeri Baru</h4>
                        <p class="text-sm text-gray-500">Buat koleksi foto baru</p>
                    </div>
                </a>

                <a href="{{ route('admin.kategori.create') }}" 
                   class="flex items-center p-4 bg-gray-50 hover:bg-purple-50 rounded-xl transition duration-300 group">
                    <div class="bg-purple-100 p-3 rounded-lg mr-4 group-hover:bg-purple-200 transition">
                        <i class="bi bi-folder-plus text-purple-600"></i>
                    </div>
                    <div>
                        <h4 class="font-medium text-gray-800">Tambah Kategori</h4>
                        <p class="text-sm text-gray-500">Buat kategori baru untuk konten</p>
                    </div>
                </a>
            </div>
        </div>
    </div>

    {{-- Recent Activity --}}
    <div class="bg-white rounded-2xl shadow-lg p-8 border border-gray-100">
        <div class="flex justify-between items-center mb-6">
            <h3 class="text-xl font-bold text-gray-800">Aktivitas Terbaru</h3>
            <span class="text-sm text-blue-600 font-medium">Lihat Semua</span>
        </div>
        <div class="space-y-4">
            <div class="flex items-center p-4 bg-blue-50 rounded-xl">
                <div class="bg-blue-100 p-2 rounded-lg mr-4">
                    <i class="bi bi-plus-circle text-blue-600"></i>
                </div>
                <div>
                    <h4 class="font-medium text-gray-800">Postingan baru dibuat</h4>
                    <p class="text-sm text-gray-500">Beberapa menit yang lalu</p>
                </div>
            </div>
            
            <div class="flex items-center p-4 bg-green-50 rounded-xl">
                <div class="bg-green-100 p-2 rounded-lg mr-4">
                    <i class="bi bi-images text-green-600"></i>
                </div>
                <div>
                    <h4 class="font-medium text-gray-800">Foto baru diunggah</h4>
                    <p class="text-sm text-gray-500">1 jam yang lalu</p>
                </div>
            </div>
        </div>
    </div>
@endsection