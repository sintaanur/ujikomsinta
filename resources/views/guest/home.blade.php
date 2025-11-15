@extends('guest.layouts.app')

@section('title', 'Beranda - SMKN 4 Bogor')

@section('content')
{{-- Hero Section Full Layer --}}
<section class="relative min-h-screen flex items-center justify-center overflow-hidden bg-gradient-to-br from-blue-900 via-blue-700 to-blue-500">
    <!-- Background Elements -->
    <div class="absolute inset-0 z-0">
        <!-- Animated Circles -->
        <div class="absolute top-1/4 left-1/4 w-64 h-64 bg-white/5 rounded-full animate-pulse"></div>
        <div class="absolute bottom-1/3 right-1/4 w-48 h-48 bg-yellow-400/10 rounded-full animate-pulse delay-1000"></div>
        <div class="absolute top-1/2 right-1/3 w-32 h-32 bg-white/10 rounded-full animate-pulse delay-500"></div>

        <!-- Grid Pattern -->
        <div class="absolute inset-0 opacity-10" style="background-image: url('data:image/svg+xml,%3Csvg width='60' height='60' viewBox='0 0 60 60' xmlns='http://www.w3.org/2000/svg'%3E%3Cg fill='none' fill-rule='evenodd'%3E%3Cg fill='%23ffffff' fill-opacity='0.4'%3E%3Ccircle cx='30' cy='30' r='1'/%3E%3C/g%3E%3C/g%3E%3C/svg%3E');"></div>
    </div>

    <!-- Main Content -->
    <div class="relative z-10 max-w-7xl px-4 mx-auto w-full">
        <div class="flex flex-col lg:flex-row items-center justify-between gap-12">
            <!-- Teks di Kiri -->
            <div class="lg:w-1/2 text-center lg:text-left">
                <h1 class="text-4xl md:text-6xl lg:text-7xl font-bold mb-6 leading-tight">
                    <span class="block text-white ">SMKN 4</span>
                    <span class="block text-yellow-400 mt-2">BOGOR</span>
                </h1>

                <p class="text-lg text-white md:text-xl lg:text-2xl mb-8 max-w-xl leading-relaxed font-light">
                    Mewujudkan Pendidikan <span class="font-semibold text-yellow-400">Berkualitas</span>,
                    <span class="font-semibold text-yellow-400">Berkarakter</span>, dan
                    <span class="font-semibold text-yellow-400">Berwawasan Lingkungan</span>
                </p>

                <!-- Stats -->
                <div class="grid grid-cols-2 text-white md:grid-cols-4 gap-4 md:gap-6 mb-8 max-w-md mx-auto lg:mx-0">
                    <div class="text-center lg:text-left">
                        <div class="text-2xl md:text-3xl font-bold text-yellow-400">25+</div>
                        <div class="text-xs md:text-sm opacity-90">Tahun Berdiri</div>
                    </div>
                    <div class="text-center lg:text-left">
                        <div class="text-2xl md:text-3xl font-bold text-yellow-400">8</div>
                        <div class="text-xs md:text-sm opacity-90">Jurusan</div>
                    </div>
                    <div class="text-center lg:text-left">
                        <div class="text-2xl md:text-3xl font-bold text-yellow-400">2000+</div>
                        <div class="text-xs md:text-sm opacity-90">Siswa</div>
                    </div>
                    <div class="text-center lg:text-left">
                        <div class="text-2xl md:text-3xl font-bold text-yellow-400">95%</div>
                        <div class="text-xs md:text-sm opacity-90">Kelulusan</div>
                    </div>
                </div>

                <!-- CTA Buttons -->
                <div class="flex flex-col sm:flex-row gap-4 justify-center lg:justify-start">
                    <a href="#tentang" class="bg-yellow-400 text-blue-900 hover:bg-yellow-500 px-6 py-3 md:px-8 md:py-4 rounded-lg font-semibold transition-all duration-300 transform hover:-translate-y-1 hover:shadow-xl text-center">
                        Jelajahi Sekolah
                    </a>
                    <a href="#" class="bg-white/20 backdrop-blur-sm border border-white/30 text-white hover:bg-white/30 px-6 py-3 md:px-8 md:py-4 rounded-lg font-semibold transition-all duration-300 transform hover:-translate-y-1 text-center">
                        Berita Terbaru
                    </a>
                </div>
            </div>

            <!-- Gambar di Kanan -->
            <div class="lg:w-1/2 flex justify-center mt-8 lg:mt-0">
                <div class="relative w-full max-w-md lg:max-w-lg xl:max-w-xl">
                    <!-- Main Image Container -->
                    <div class="relative bg-white/20 backdrop-blur-sm border-2 border-white/30 rounded-xl overflow-hidden shadow-2xl transform hover:scale-105 transition-transform duration-300">
                        <!-- Gambar utama -->
                        <div class="aspect-w-16 aspect-h-12">
                            <img src="{{ asset('images/bangunan.jpg') }}" alt="SMKN 4 BOGOR" class="w-full h-full object-cover">
                        </div>

                        
                        <!-- Efek sudut dekoratif -->
                        <div class="absolute top-0 right-0 w-16 h-16 bg-yellow-400/30 clip-triangle"></div>
                        <div class="absolute bottom-0 left-0 w-12 h-12 bg-yellow-400/20 rounded-tr-full"></div>
                    </div>
                    
                    <!-- Floating Elements -->
                    <div class="absolute -bottom-4 -left-4 w-20 h-20 bg-white/10 rounded-xl backdrop-blur-sm border border-white/20 transform rotate-12 hidden md:block"></div>
                    <div class="absolute -top-4 -right-4 w-16 h-16 bg-yellow-400/20 rounded-full backdrop-blur-sm border border-yellow-400/30 hidden md:block"></div>
                </div>
            </div>
        </div>
    </div>

    <!-- Scroll Indicator -->
    <div class="absolute bottom-8 left-1/2 transform -translate-x-1/2 z-10 animate-bounce">
        <a href="#tentang" class="block p-2 bg-white/20 backdrop-blur-sm rounded-full border border-white/30">
            <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 14l-7 7m0 0l-7-7m7 7V3"></path>
            </svg>
        </a>
    </div>
</section>

<style>
.clip-triangle {
    clip-path: polygon(0 0, 100% 0, 100% 100%);
}
.aspect-w-16 {
    position: relative;
    padding-bottom: 75%; /* 4:3 aspect ratio */
}
.aspect-w-16 > * {
    position: absolute;
    height: 100%;
    width: 100%;
    top: 0;
    right: 0;
    bottom: 0;
    left: 0;
}
</style>

{{-- Tentang Sekolah --}}
<section id="tentang" class="py-20 bg-white">
    <div class="max-w-6xl mx-auto px-4">
        <div class="grid lg:grid-cols-2 gap-12 items-center">
            <!-- Content -->
            <div>
                <div class="inline-block bg-primary/10 text-primary px-4 py-2 rounded-full text-sm font-semibold mb-4">
                    Tentang Kami
                </div>
                <h2 class="text-4xl md:text-5xl font-bold text-gray-800 mb-6">
                    SMKN 4 <span class="text-primary">Bogor</span>
                </h2>

                <div class="space-y-4 text-lg text-gray-700">
                    <p>
                        <strong class="text-primary">SMKN 4 Bogor</strong> merupakan salah satu sekolah menengah kejuruan terkemuka di Kota Bogor yang telah berdiri sejak tahun 1980. Kami berkomitmen untuk menghasilkan lulusan yang kompeten, berkarakter kuat, dan siap bersaing di dunia kerja.
                    </p>
                    <p>
                        Dengan fasilitas yang lengkap dan tenaga pengajar yang profesional, kami menyelenggarakan pendidikan berbasis kompetensi yang mengintegrasikan pengetahuan, keterampilan, dan sikap kerja sesuai dengan perkembangan industri.
                    </p>
                </div>

                <!-- Vision Card -->
                <div class="mt-8 p-6 bg-gradient-to-r from-primary to-primary-light rounded-2xl text-white">
                    <h3 class="text-xl font-bold mb-2">Visi Kami</h3>
                    <p class="text-lg italic">
                        "Menjadi SMK Unggul yang Berbudaya Lingkungan dan Berdaya Saing Global"
                    </p>
                </div>
            </div>

            <!-- Image & Stats -->
            <div class="space-y-6">
                <div class="relative group">
                    <div class="absolute -inset-4 bg-gradient-to-r from-primary to-accent rounded-2xl blur opacity-25 group-hover:opacity-75 transition duration-1000"></div>
                    <div class="relative bg-white p-2 rounded-xl shadow-xl">
                        <img src="/images/kepala-sekola.jpg" alt="Kepala Sekolah SMKN 4 Bogor" class="w-full rounded-lg shadow-md">
                    </div>
                </div>

                <!-- Quick Stats -->
                <div class="grid grid-cols-3 gap-4">
                    <div class="text-center p-4 bg-gray-50 rounded-lg">
                        <div class="text-2xl font-bold text-primary">40+</div>
                        <div class="text-sm text-gray-600">Guru</div>
                    </div>
                    <div class="text-center p-4 bg-gray-50 rounded-lg">
                        <div class="text-2xl font-bold text-primary">15+</div>
                        <div class="text-sm text-gray-600">Lab</div>
                    </div>
                    <div class="text-center p-4 bg-gray-50 rounded-lg">
                        <div class="text-2xl font-bold text-primary">85%</div>
                        <div class="text-sm text-gray-600">Penyerapan Kerja</div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- Jurusan Unggulan --}}
<section class="py-20 bg-gray-50">
    <div class="max-w-6xl mx-auto px-4">
        <div class="text-center mb-16">
            <h2 class="text-4xl md:text-5xl font-bold text-gray-800 mb-4">
                Jurusan <span class="text-primary">Unggulan</span>
            </h2>
            <p class="text-xl text-gray-600 max-w-2xl mx-auto">
                Pilih jalur karir Anda dengan jurusan-jurusan terbaik yang relevan dengan kebutuhan industri masa kini
            </p>
            <div class="w-24 h-1 bg-gradient-to-r from-primary to-accent mx-auto mt-6 rounded-full"></div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-8">
            @php
            $jurusan = [
            ['img'=>'/images/tpfl.png','nama'=>'Teknik Pengelasan & Fabrikasi Logam', 'color'=>'from-blue-500 to-blue-700'],
            ['img'=>'/images/TO.png','nama'=>'Teknik Otomotif', 'color'=>'from-red-500 to-red-700'],
            ['img'=>'/images/tjkt.png','nama'=>'Teknik Jaringan Komputer', 'color'=>'from-green-500 to-green-700'],
            ['img'=>'/images/PPLG.png','nama'=>'Pengembangan Perangkat Lunak & Gim', 'color'=>'from-purple-500 to-purple-700'],
            ];
            @endphp

            @foreach($jurusan as $j)
            <div class="group relative bg-white rounded-2xl shadow-lg overflow-hidden hover:shadow-2xl transition-all duration-500 transform hover:-translate-y-4">
                <!-- Header dengan gradient -->
                <div class="h-32 bg-gradient-to-r {{ $j['color'] }} flex items-center justify-center p-4 relative overflow-hidden">
                    <div class="absolute inset-0 bg-black/20"></div>
                    <img src="{{ $j['img'] }}" alt="{{ $j['nama'] }}" class="h-16 object-contain relative z-10 transition duration-500 group-hover:scale-110" loading="lazy">
                </div>

                <!-- Content -->
                <div class="p-6">
                    <h3 class="text-lg font-bold text-gray-800 text-center mb-4 leading-tight">
                        {{ $j['nama'] }}
                    </h3>
                </div>
            </div>
            @endforeach
        </div>

    </div>
</section>
{{-- CTA Section --}}
<section class="py-20 bg-gradient-to-r from-primary to-primary-dark text-white">
    <div class="max-w-4xl mx-auto px-4 text-center">
        <h2 class="text-3xl md:text-4xl font-bold mb-6">Siap Bergabung dengan Keluarga Besar SMKN 4 Bogor?</h2>
        <p class="text-xl mb-8 max-w-2xl mx-auto opacity-90">
            Daftarkan diri Anda sekarang dan raih masa depan gemilang bersama kami
        </p>
        <div class="flex flex-col sm:flex-row justify-center gap-4">
            <a href="#" class="bg-accent text-primary-dark hover:bg-accent-dark px-8 py-4 rounded-lg font-semibold transition-all duration-300 transform hover:-translate-y-1 hover:shadow-xl">
                Informasi Pendaftaran
            </a>
            <a href="#" class="bg-white/20 backdrop-blur-sm border border-white/30 hover:bg-white/30 px-8 py-4 rounded-lg font-semibold transition-all duration-300 transform hover:-translate-y-1">
                Hubungi Kami
            </a>
        </div>
    </div>
</section>
@endsection