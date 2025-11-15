@extends('guest.layouts.app')

@section('title', 'Galeri - SMKN 4 Bogor')

@section('content')

<!-- Hero Section -->
<section class="relative bg-gradient-to-br from-primary-dark via-primary to-primary-light py-20 md:py-28">
    <div class="absolute inset-0 overflow-hidden">
        <!-- Background Pattern -->
        <div class="absolute inset-0 opacity-10">
            <div class="absolute top-1/4 left-1/4 w-64 h-64 bg-white rounded-full animate-pulse"></div>
            <div class="absolute bottom-1/3 right-1/4 w-48 h-48 bg-accent/20 rounded-full animate-pulse delay-1000"></div>
            <div class="absolute top-1/2 right-1/3 w-32 h-32 bg-white/10 rounded-full animate-pulse delay-500"></div>
        </div>
    </div>

    <div class="relative max-w-7xl mx-auto px-4 text-center text-white">
        <h1 class="text-4xl md:text-6xl font-bold mb-6 leading-tight">
            Galeri <span class="text-accent">SMKN 4 Bogor</span>
        </h1>
        <p class="text-xl md:text-2xl mb-8 max-w-3xl mx-auto opacity-90 leading-relaxed">
            Jelajahi momen-momen berharga dan dokumentasi kegiatan sekolah kami
        </p>
        
        <!-- Stats -->
        <div class="grid grid-cols-3 gap-8 max-w-2xl mx-auto mb-12">
            <div class="text-center">
                <div class="text-3xl font-bold text-accent">{{ $galeri->count() }}+</div>
                <div class="text-sm opacity-80">Album Galeri</div>
            </div>
            <div class="text-center">
                <div class="text-3xl font-bold text-accent">
                    {{ $galeri->sum(function($album) { return $album->galery->sum(function($galery) { return $galery->foto->count(); }); }) }}+
                </div>
                <div class="text-sm opacity-80">Foto Dokumentasi</div>
            </div>
            <div class="text-center">
                <div class="text-3xl font-bold text-accent">{{ $kategoriCount ?? '10' }}+</div>
                <div class="text-sm opacity-80">Kategori Kegiatan</div>
            </div>
        </div>
    </div>

    <!-- Wave Divider -->
    <div class="absolute bottom-0 left-0 right-0">
        <svg class="w-full h-12" viewBox="0 0 1200 120" preserveAspectRatio="none">
            <path d="M0,0V46.29c47.79,22.2,103.59,32.17,158,28,70.36-5.37,136.33-33.31,206.8-37.5C438.64,32.43,512.34,53.67,583,72.05c69.27,18,138.3,24.88,209.4,13.08,36.15-6,69.85-17.84,104.45-29.34C989.49,25,1113-14.29,1200,52.47V0Z" opacity=".25" class="fill-current text-white"></path>
            <path d="M0,0V15.81C13,36.92,27.64,56.86,47.69,72.05,99.41,111.27,165,111,224.58,91.58c31.15-10.15,60.09-26.07,89.67-39.8,40.92-19,84.73-46,130.83-49.67,36.26-2.85,70.9,9.42,98.6,31.56,31.77,25.39,62.32,62,103.63,73,40.44,10.79,81.35-6.69,119.13-24.28s75.16-39,116.92-43.05c59.73-5.85,113.28,22.88,168.9,38.84,30.2,8.66,59,6.17,87.09-7.5,22.43-10.89,48-26.93,60.65-49.24V0Z" opacity=".5" class="fill-current text-white"></path>
            <path d="M0,0V5.63C149.93,59,314.09,71.32,475.83,42.57c43-7.64,84.23-20.12,127.61-26.46,59-8.63,112.48,12.24,165.56,35.4C827.93,77.22,886,95.24,951.2,90c86.53-7,172.46-45.71,248.8-84.81V0Z" class="fill-current text-white"></path>
        </svg>
    </div>
</section>

<!-- Filter & Search Section -->
<section class="py-12 bg-white">
    <div class="max-w-7xl mx-auto px-4">
        <div class="flex flex-col lg:flex-row gap-8 items-center justify-between">
            <!-- Search Box -->
            <div class="flex-1 max-w-2xl w-full">
                <div class="relative">
                    <input type="text"
                        id="search-input"
                        placeholder="Cari album galeri..."
                        class="w-full px-6 py-4 bg-gray-50 border border-gray-200 rounded-2xl focus:ring-2 focus:ring-primary focus:border-transparent transition duration-300 shadow-sm focus:shadow-md">
                    <svg class="w-5 h-5 absolute right-4 top-1/2 transform -translate-y-1/2 text-gray-400"
                        fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                    </svg>
                </div>
            </div>

            <!-- Filter Buttons -->
            <div class="flex flex-wrap gap-3 justify-center">
                <button class="filter-btn active px-6 py-3 bg-primary text-white rounded-xl font-semibold transition-all duration-300 transform hover:-translate-y-1 hover:shadow-lg"
                        data-filter="all">
                    Semua Album
                </button>
                @php
                    $kategories = $galeri->pluck('kategori')->filter()->unique('id');
                @endphp
                @foreach($kategories as $kategori)
                <button class="filter-btn px-6 py-3 bg-gray-100 text-gray-700 hover:bg-primary hover:text-white rounded-xl font-semibold transition-all duration-300 transform hover:-translate-y-1"
                        data-filter="{{ $kategori->judul ?? 'uncategorized' }}">
                    {{ $kategori->judul }}
                </button>
                @endforeach
            </div>
        </div>
    </div>
</section>

<!-- Gallery Grid -->
<section class="py-16 bg-gray-50">
    <div class="max-w-7xl mx-auto px-4">
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-8" id="gallery-container">
            @foreach($galeri as $album)
            @php
                $galeryPertama = $album->galery->first();
                $fotoUtama = $galeryPertama ? $galeryPertama->foto->first() : null;
                $totalFoto = $album->galery->sum(function($galery) {
                    return $galery->foto->count();
                });
            @endphp

            <div class="gallery-item group"
                data-category="{{ $album->kategori->judul ?? 'all' }}"
                data-title="{{ strtolower($album->judul) }}">
                <a href="{{ route('guest.galeri.show', $album->id) }}" class="block">
                    <div class="bg-white rounded-2xl shadow-lg overflow-hidden transition-all duration-500 hover:shadow-2xl hover:-translate-y-3 border border-gray-100">

                        <!-- Image Container -->
                        <div class="relative overflow-hidden h-64">
                            <img src="{{ $fotoUtama ? $fotoUtama->file : asset('images/default-album.jpg') }}"
                                alt="{{ $album->judul }}"
                                class="w-full h-full object-cover transition duration-700 group-hover:scale-110"
                                loading="lazy">

                            <!-- Gradient Overlay -->
                            <div class="absolute inset-0 bg-gradient-to-t from-black/70 via-transparent to-transparent opacity-0 group-hover:opacity-100 transition duration-500"></div>

                            <!-- Photo Count Badge -->
                            <div class="absolute top-4 right-4 bg-white/90 backdrop-blur-sm rounded-full px-3 py-2 shadow-lg">
                                <div class="flex items-center space-x-2">
                                    <svg class="w-4 h-4 text-primary" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd"
                                            d="M4 5a2 2 0 00-2 2v8a2 2 0 002 2h12a2 2 0 002-2V7a2 2 0 00-2-2h-1.586a1 1 0 01-.707-.293l-1.121-1.121A2 2 0 0011.172 3H8.828a2 2 0 00-1.414.586L6.293 4.707A1 1 0 015.586 5H4zm6 9a3 3 0 100-6 3 3 0 000 6z"
                                            clip-rule="evenodd" />
                                    </svg>
                                    <span class="text-sm font-bold text-gray-800">{{ $totalFoto }} Foto</span>
                                </div>
                            </div>

                            <!-- Category Badge -->
                            @if($album->kategori)
                            <div class="absolute top-4 left-4">
                                <span class="bg-accent text-primary-dark px-3 py-2 rounded-full text-xs font-semibold shadow-lg">
                                    {{ $album->kategori->judul }}
                                </span>
                            </div>
                            @endif

                            <!-- View Button -->
                            <div class="absolute bottom-4 left-1/2 transform -translate-x-1/2 opacity-0 group-hover:opacity-100 transition duration-500">
                                <div class="bg-accent text-primary-dark px-6 py-3 rounded-xl font-bold shadow-lg transform group-hover:scale-105 transition duration-300">
                                    Lihat Album
                                </div>
                            </div>
                        </div>

                        <!-- Content -->
                        <div class="p-6">
                            <h3 class="font-bold text-xl text-gray-800 mb-3 group-hover:text-primary transition duration-300 line-clamp-2 leading-tight">
                                {{ $album->judul }}
                            </h3>

                            <p class="text-gray-600 text-sm mb-4 line-clamp-2 leading-relaxed">
                                {{ $album->deskripsi ?? 'Kumpulan foto dokumentasi kegiatan sekolah' }}
                            </p>

                            <div class="flex justify-between items-center text-sm text-gray-500 border-t border-gray-100 pt-4">
                                <div class="flex items-center space-x-2">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                    </svg>
                                    <span>{{ $album->created_at->format('d M Y') }}</span>
                                </div>
                                <div class="flex items-center space-x-2 text-primary font-semibold group-hover:text-primary-dark transition duration-300">
                                    <span>Lihat Detail</span>
                                    <svg class="w-4 h-4 transform group-hover:translate-x-1 transition duration-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M14 5l7 7m0 0l-7 7m7-7H3" />
                                    </svg>
                                </div>
                            </div>
                        </div>
                    </div>
                </a>
            </div>
            @endforeach
        </div>

        <!-- Empty State -->
        @if($galeri->count() === 0)
        <div class="text-center py-20">
            <div class="max-w-md mx-auto">
                <div class="w-32 h-32 mx-auto mb-6 bg-gray-100 rounded-full flex items-center justify-center">
                    <svg class="w-16 h-16 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1"
                            d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                    </svg>
                </div>
                <h3 class="text-3xl font-bold text-gray-600 mb-4">Belum Ada Album Galeri</h3>
                <p class="text-gray-500 text-lg mb-8">
                    Saat ini belum ada album galeri yang tersedia. Silakan kembali lagi nanti.
                </p>
                <a href="{{ route('guest.home') }}" 
                   class="inline-flex items-center bg-primary hover:bg-primary-dark text-white px-8 py-4 rounded-xl font-semibold transition-all duration-300 transform hover:-translate-y-1 hover:shadow-lg">
                    <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                    </svg>
                    Kembali ke Beranda
                </a>
            </div>
        </div>
        @endif

        <!-- Load More Button -->
        @if($galeri->count() > 8)
        <div class="text-center mt-16">
            <button id="load-more" class="bg-primary hover:bg-primary-dark text-white px-12 py-4 rounded-xl font-semibold transition-all duration-300 shadow-lg hover:shadow-xl transform hover:-translate-y-1">
                <span class="flex items-center space-x-3">
                    <span>Muat Lebih Banyak Album</span>
                    <svg class="w-5 h-5 transform group-hover:translate-y-1 transition duration-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 14l-7 7m0 0l-7-7m7 7V3" />
                    </svg>
                </span>
            </button>
        </div>
        @endif
    </div>
</section>

<!-- CTA Section -->
<section class="py-20 bg-white">
    <div class="max-w-4xl mx-auto px-4 text-center">
        <h2 class="text-3xl md:text-4xl font-bold text-gray-800 mb-6">
            Ingin Melihat Lebih Banyak?
        </h2>
        <p class="text-xl text-gray-600 mb-8 max-w-2xl mx-auto">
            Ikuti terus perkembangan dan kegiatan terbaru SMKN 4 Bogor melalui galeri dokumentasi kami.
        </p>
        <div class="flex flex-col sm:flex-row justify-center gap-4">
            <a href="{{ route('guest.berita.index') }}" 
               class="bg-primary hover:bg-primary-dark text-white px-8 py-4 rounded-xl font-semibold transition-all duration-300 transform hover:-translate-y-1 hover:shadow-lg">
                Lihat Berita Terbaru
            </a>
            <a href="{{ route('guest.home') }}" 
               class="bg-gray-100 hover:bg-gray-200 text-gray-700 px-8 py-4 rounded-xl font-semibold transition-all duration-300 transform hover:-translate-y-1">
                Kembali ke Beranda
            </a>
        </div>
    </div>
</section>

<style>
    .gallery-item {
        opacity: 1;
        transform: translateY(0);
        transition: all 0.5s ease;
    }

    .gallery-item.hidden {
        opacity: 0;
        transform: translateY(20px);
        display: none;
    }

    .filter-btn.active {
        background: linear-gradient(135deg, var(--color-primary), var(--color-primary-dark));
        transform: translateY(-2px);
        box-shadow: 0 10px 25px rgba(20, 71, 230, 0.3);
    }

    .line-clamp-2 {
        display: -webkit-box;
        -webkit-line-clamp: 2;
        -webkit-box-orient: vertical;
        overflow: hidden;
    }

    @keyframes fadeInUp {
        from {
            opacity: 0;
            transform: translateY(30px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    .gallery-item {
        animation: fadeInUp 0.6s ease-out;
    }
</style>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const filterButtons = document.querySelectorAll('.filter-btn');
        const galleryItems = document.querySelectorAll('.gallery-item');
        const loadMoreBtn = document.getElementById('load-more');
        const searchInput = document.getElementById('search-input');

        // Initialize with first 8 items visible
        let visibleCount = 8;
        galleryItems.forEach((item, index) => {
            if (index >= visibleCount) {
                item.classList.add('hidden');
            }
        });

        // Load More functionality
        if (loadMoreBtn) {
            loadMoreBtn.addEventListener('click', function() {
                const currentlyHidden = Array.from(document.querySelectorAll('.gallery-item.hidden'));
                const toShow = currentlyHidden.slice(0, 8);
                
                toShow.forEach((item, index) => {
                    setTimeout(() => {
                        item.classList.remove('hidden');
                        item.style.animation = 'fadeInUp 0.6s ease-out';
                    }, index * 100);
                });

                // Hide load more button if no more items
                if (document.querySelectorAll('.gallery-item.hidden').length === 0) {
                    loadMoreBtn.style.display = 'none';
                }
            });
        }

        // Search functionality
        if (searchInput) {
            searchInput.addEventListener('input', function() {
                const searchTerm = this.value.toLowerCase().trim();
                
                galleryItems.forEach(item => {
                    const title = item.getAttribute('data-title');
                    const category = item.getAttribute('data-category');
                    
                    if (title.includes(searchTerm) || category.includes(searchTerm)) {
                        item.classList.remove('hidden');
                    } else {
                        item.classList.add('hidden');
                    }
                });

                // Show load more button when searching
                if (loadMoreBtn) {
                    loadMoreBtn.style.display = 'block';
                }
            });
        }

        // Filter functionality
        filterButtons.forEach(button => {
            button.addEventListener('click', function() {
                const filterValue = this.getAttribute('data-filter');
                
                // Update active state
                filterButtons.forEach(btn => btn.classList.remove('active'));
                this.classList.add('active');
                
                // Filter items
                galleryItems.forEach(item => {
                    const category = item.getAttribute('data-category');
                    
                    if (filterValue === 'all' || category === filterValue) {
                        item.classList.remove('hidden');
                    } else {
                        item.classList.add('hidden');
                    }
                });

                // Reset visible count when filtering
                visibleCount = 8;
                const allVisibleItems = Array.from(document.querySelectorAll('.gallery-item:not(.hidden)'));
                allVisibleItems.forEach((item, index) => {
                    if (index >= visibleCount) {
                        item.classList.add('hidden');
                    }
                });

                // Show load more button if there are more items
                if (loadMoreBtn && allVisibleItems.length > visibleCount) {
                    loadMoreBtn.style.display = 'block';
                } else if (loadMoreBtn) {
                    loadMoreBtn.style.display = 'none';
                }
            });
        });

        // Add loading animation for images
        const images = document.querySelectorAll('img');
        images.forEach(img => {
            img.addEventListener('load', function() {
                this.style.opacity = '1';
            });
            img.style.opacity = '0';
            img.style.transition = 'opacity 0.3s ease';
        });
    });
</script>

@endsection