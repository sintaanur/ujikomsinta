@extends('guest.layouts.app')

@section('title', 'Berita - SMKN 4 Bogor')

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
            Berita <span class="text-accent">SMKN 4 Bogor</span>
        </h1>
        <p class="text-xl md:text-2xl mb-8 max-w-3xl mx-auto opacity-90 leading-relaxed">
            Informasi terkini seputar kegiatan, prestasi, dan perkembangan terbaru di lingkungan sekolah kami
        </p>
        
        <!-- Stats -->
        <div class="grid grid-cols-3 gap-8 max-w-2xl mx-auto">
            <div class="text-center">
                <div class="text-3xl font-bold text-accent">{{ $berita->count() }}+</div>
                <div class="text-sm opacity-80">Berita Terbit</div>
            </div>
            <div class="text-center">
                <div class="text-3xl font-bold text-accent">{{ $kategoriCount ?? '5' }}+</div>
                <div class="text-sm opacity-80">Kategori</div>
            </div>
            <div class="text-center">
                <div class="text-3xl font-bold text-accent">{{ $totalViews ?? '2500' }}+</div>
                <div class="text-sm opacity-80">Pembaca</div>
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
                        placeholder="Cari berita..."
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
                    Semua Berita
                </button>
                @php
                    $kategories = $berita->pluck('kategori')->filter()->unique('id');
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

<!-- Main Content -->
<section class="py-16 bg-gray-50">
    <div class="max-w-7xl mx-auto px-4">
        @if($berita->count())
            <!-- Featured News -->
            <div class="mb-16">
                <div class="bg-white rounded-2xl shadow-xl overflow-hidden border border-gray-100">
                    <div class="grid grid-cols-1 lg:grid-cols-2 gap-0">
                        <!-- Image Section -->
                        <div class="relative h-80 lg:h-96">
                            <img 
                                src="{{ $berita->first()->gambar ?? asset('images/default-news.jpg') }}" 
                                alt="{{ $berita->first()->judul }}"
                                class="w-full h-full object-cover transition duration-700 hover:scale-105"
                                loading="lazy"
                            >
                            <!-- Overlay -->
                            <div class="absolute inset-0 bg-gradient-to-t from-black/60 via-transparent to-transparent"></div>
                            
                            <!-- Featured Badge -->
                            <div class="absolute top-6 left-6">
                                <span class="bg-accent text-primary-dark px-4 py-2 rounded-xl text-sm font-bold shadow-lg">
                                    🔥 Berita Utama
                                </span>
                            </div>

                            <!-- Category Badge -->
                            @if($berita->first()->kategori)
                            <div class="absolute top-6 right-6">
                                <span class="bg-primary text-white px-3 py-2 rounded-lg text-sm font-semibold backdrop-blur-sm">
                                    {{ $berita->first()->kategori->judul }}
                                </span>
                            </div>
                            @endif
                        </div>

                        <!-- Content Section -->
                        <div class="p-8 lg:p-12 flex flex-col justify-center">
                            <div class="flex items-center gap-4 mb-6">
                                <div class="flex items-center text-gray-500 text-sm">
                                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                                    </svg>
                                    {{ $berita->first()->created_at->format('d M Y') }}
                                </div>
                                <div class="flex items-center text-gray-500 text-sm">
                                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                    </svg>
                                    {{ $berita->first()->created_at->diffForHumans() }}
                                </div>
                            </div>

                            <h2 class="text-3xl lg:text-4xl font-bold text-gray-900 mb-6 leading-tight">
                                {{ $berita->first()->judul }}
                            </h2>

                            <p class="text-gray-600 mb-8 text-lg leading-relaxed line-clamp-3">
                                {{ Str::limit(strip_tags($berita->first()->isi), 200, '...') }}
                            </p>

                            <div class="flex items-center justify-between">
                                <a 
                                    href="{{ route('guest.berita.show', $berita->first()->id) }}" 
                                    class="bg-primary hover:bg-primary-dark text-white px-8 py-4 rounded-xl font-semibold transition-all duration-300 transform hover:-translate-y-1 hover:shadow-lg flex items-center space-x-2"
                                >
                                    <span>Baca Selengkapnya</span>
                                    <svg class="w-5 h-5 transform group-hover:translate-x-1 transition duration-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"/>
                                    </svg>
                                </a>

                                <div class="flex items-center text-gray-500 bg-gray-100 px-4 py-2 rounded-lg">
                                    <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                                    </svg>
                                    <span class="font-semibold">{{ rand(150, 500) }}x</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- News Grid -->
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8 mb-16">
                @foreach($berita->skip(1) as $item)
                    <div class="news-item group bg-white rounded-2xl shadow-lg overflow-hidden border border-gray-100 hover:shadow-2xl transition-all duration-500 transform hover:-translate-y-2"
                         data-category="{{ $item->kategori->judul ?? 'all' }}"
                         data-title="{{ strtolower($item->judul) }}">
                        
                        <!-- Image -->
                        <div class="relative h-48 overflow-hidden">
                            <img 
                                src="{{ $item->gambar ?? asset('images/default-news.jpg') }}" 
                                alt="{{ $item->judul }}"
                                class="w-full h-full object-cover transition duration-700 group-hover:scale-110"
                                loading="lazy"
                            >
                            <!-- Gradient Overlay -->
                            <div class="absolute inset-0 bg-gradient-to-t from-black/50 via-transparent to-transparent opacity-0 group-hover:opacity-100 transition duration-500"></div>
                            
                            <!-- Category Badge -->
                            @if($item->kategori)
                            <div class="absolute top-4 left-4">
                                <span class="bg-primary text-white px-3 py-1 rounded-lg text-xs font-semibold backdrop-blur-sm">
                                    {{ $item->kategori->judul }}
                                </span>
                            </div>
                            @endif

                            <!-- View Count -->
                            <div class="absolute top-4 right-4 opacity-0 group-hover:opacity-100 transition duration-500">
                                <div class="bg-black/50 text-white px-2 py-1 rounded text-xs backdrop-blur-sm">
                                    <svg class="w-3 h-3 inline mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                                    </svg>
                                    {{ rand(50, 200) }}
                                </div>
                            </div>

                            <!-- Read More Overlay -->
                            <div class="absolute bottom-4 left-1/2 transform -translate-x-1/2 opacity-0 group-hover:opacity-100 transition duration-500">
                                <div class="bg-accent text-primary-dark px-4 py-2 rounded-lg font-semibold text-sm">
                                    Baca Berita
                                </div>
                            </div>
                        </div>

                        <!-- Content -->
                        <div class="p-6">
                            <div class="flex items-center text-gray-500 text-sm mb-3">
                                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                                </svg>
                                {{ $item->created_at->format('d M Y') }}
                            </div>

                            <h3 class="text-xl font-bold text-gray-900 mb-3 line-clamp-2 leading-tight group-hover:text-primary transition duration-300">
                                {{ $item->judul }}
                            </h3>

                            <p class="text-gray-600 mb-4 line-clamp-3 leading-relaxed text-sm">
                                {{ Str::limit(strip_tags($item->isi), 120, '...') }}
                            </p>

                            <div class="flex items-center justify-between pt-4 border-t border-gray-100">
                                <div class="flex items-center text-gray-500 text-sm">
                                    <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                                    </svg>
                                    {{ $item->petugas->username ?? 'Admin' }}
                                </div>
                                <a 
                                    href="{{ route('guest.berita.show', $item->id) }}" 
                                    class="inline-flex items-center text-primary font-semibold text-sm hover:text-primary-dark transition duration-300 group"
                                >
                                    Baca Lengkap
                                    <svg class="w-4 h-4 ml-2 transform group-hover:translate-x-1 transition duration-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"/>
                                    </svg>
                                </a>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>

            <!-- Load More Button -->
            @if($berita->count() > 7)
            <div class="text-center">
                <button id="load-more" class="bg-primary hover:bg-primary-dark text-white px-12 py-4 rounded-xl font-semibold transition-all duration-300 shadow-lg hover:shadow-xl transform hover:-translate-y-1">
                    <span class="flex items-center space-x-3">
                        <span>Muat Lebih Banyak Berita</span>
                        <svg class="w-5 h-5 transform group-hover:translate-y-1 transition duration-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 14l-7 7m0 0l-7-7m7 7V3"/>
                        </svg>
                    </span>
                </button>
            </div>
            @endif

        @else
            <!-- Empty State -->
            <div class="text-center py-20">
                <div class="max-w-md mx-auto">
                    <div class="w-32 h-32 mx-auto mb-6 bg-gray-100 rounded-full flex items-center justify-center">
                        <svg class="w-16 h-16 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m2 13a2 2 0 002-2V9a2 2 0 00-2-2h-2m-4-3H9m0 0v12m0 0h6m-6 0H9"/>
                        </svg>
                    </div>
                    <h3 class="text-3xl font-bold text-gray-600 mb-4">Belum Ada Berita</h3>
                    <p class="text-gray-500 text-lg mb-8 leading-relaxed">
                        Saat ini belum ada berita yang tersedia. Silakan kembali lagi nanti untuk update berita terbaru dari SMKN 4 Bogor.
                    </p>
                    <a href="{{ route('guest.home') }}" 
                       class="inline-flex items-center bg-primary hover:bg-primary-dark text-white px-8 py-4 rounded-xl font-semibold transition-all duration-300 transform hover:-translate-y-1 hover:shadow-lg">
                        <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
                        </svg>
                        Kembali ke Beranda
                    </a>
                </div>
            </div>
        @endif
    </div>
</section>


<style>
.news-item {
    opacity: 1;
    transform: translateY(0);
    transition: all 0.5s ease;
}

.news-item.hidden {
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

.line-clamp-3 {
    display: -webkit-box;
    -webkit-line-clamp: 3;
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

.news-item {
    animation: fadeInUp 0.6s ease-out;
}
</style>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const filterButtons = document.querySelectorAll('.filter-btn');
    const newsItems = document.querySelectorAll('.news-item');
    const loadMoreBtn = document.getElementById('load-more');
    const searchInput = document.getElementById('search-input');

    // Initialize with first 6 items visible (excluding featured)
    let visibleCount = 6;
    newsItems.forEach((item, index) => {
        if (index >= visibleCount) {
            item.classList.add('hidden');
        }
    });

    // Load More functionality
    if (loadMoreBtn) {
        loadMoreBtn.addEventListener('click', function() {
            const currentlyHidden = Array.from(document.querySelectorAll('.news-item.hidden'));
            const toShow = currentlyHidden.slice(0, 3);
            
            toShow.forEach((item, index) => {
                setTimeout(() => {
                    item.classList.remove('hidden');
                    item.style.animation = 'fadeInUp 0.6s ease-out';
                }, index * 100);
            });

            // Hide load more button if no more items
            if (document.querySelectorAll('.news-item.hidden').length === 0) {
                loadMoreBtn.style.display = 'none';
            }
        });
    }

    // Search functionality
    if (searchInput) {
        searchInput.addEventListener('input', function() {
            const searchTerm = this.value.toLowerCase().trim();
            
            newsItems.forEach(item => {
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
            newsItems.forEach(item => {
                const category = item.getAttribute('data-category');
                
                if (filterValue === 'all' || category === filterValue) {
                    item.classList.remove('hidden');
                } else {
                    item.classList.add('hidden');
                }
            });

            // Reset visible count when filtering
            visibleCount = 6;
            const allVisibleItems = Array.from(document.querySelectorAll('.news-item:not(.hidden)'));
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