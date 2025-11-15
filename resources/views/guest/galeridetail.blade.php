@extends('guest.layouts.app')

@section('title', $post->judul ?? 'Detail Galeri - SMKN 4 Bogor')

@section('content')

<!-- Hero Section -->
<section class="relative bg-gradient-to-br from-primary-dark via-primary to-primary-light py-16 md:py-20">
    <div class="absolute inset-0 overflow-hidden">
        <!-- Background Pattern -->
        <div class="absolute inset-0 opacity-10">
            <div class="absolute top-1/4 left-1/4 w-64 h-64 bg-white rounded-full animate-pulse"></div>
            <div class="absolute bottom-1/3 right-1/4 w-48 h-48 bg-accent/20 rounded-full animate-pulse delay-1000"></div>
        </div>
    </div>

    <div class="relative max-w-7xl mx-auto px-4 text-center text-white">
        <nav class="flex justify-center items-center space-x-2 text-sm text-white/80 mb-6">
            <a href="{{ route('guest.home') }}" class="hover:text-white transition duration-300">Beranda</a>
            <span class="text-white/50">›</span>
            <a href="{{ route('guest.galeri.index') }}" class="hover:text-white transition duration-300">Galeri</a>
            <span class="text-white/50">›</span>
            <span class="text-white font-semibold">{{ Str::limit($post->judul, 40) }}</span>
        </nav>

        <h1 class="text-3xl md:text-5xl font-bold mb-4 leading-tight">
            {{ $post->judul }}
        </h1>
        <p class="text-lg md:text-xl opacity-90 max-w-3xl mx-auto leading-relaxed">
            {{ $post->isi ?? 'Kumpulan foto dokumentasi kegiatan SMKN 4 Bogor' }}
        </p>

        <!-- Album Stats -->
        <div class="flex flex-wrap justify-center gap-6 mt-8">
            <div class="flex items-center space-x-2 bg-white/10 backdrop-blur-sm rounded-xl px-4 py-2">
                <svg class="w-5 h-5 text-accent" fill="currentColor" viewBox="0 0 20 20">
                    <path fill-rule="evenodd" d="M4 5a2 2 0 00-2 2v8a2 2 0 002 2h12a2 2 0 002-2V7a2 2 0 00-2-2h-1.586a1 1 0 01-.707-.293l-1.121-1.121A2 2 0 0011.172 3H8.828a2 2 0 00-1.414.586L6.293 4.707A1 1 0 015.586 5H4zm6 9a3 3 0 100-6 3 3 0 000 6z" clip-rule="evenodd" />
                </svg>
                <span class="font-semibold">
                    {{ $post->galery->sum(function($galery) { return $galery->foto->count(); }) }} Foto
                </span>
            </div>
            <div class="flex items-center space-x-2 bg-white/10 backdrop-blur-sm rounded-xl px-4 py-2">
                <svg class="w-5 h-5 text-accent" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                </svg>
                <span class="font-semibold">{{ $post->created_at->format('d M Y') }}</span>
            </div>
            @if($post->kategori)
            <div class="flex items-center space-x-2 bg-accent/20 backdrop-blur-sm rounded-xl px-4 py-2">
                <span class="font-semibold text-accent">{{ $post->kategori->judul }}</span>
            </div>
            @endif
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

<!-- Main Content -->
<section class="py-12 bg-gray-50">
    <div class="max-w-7xl mx-auto px-4">
        <div class="grid grid-cols-1 lg:grid-cols-4 gap-8">

            <!-- Gallery Slider - Main Content -->
            <div class="lg:col-span-3">
                <div class="bg-white rounded-2xl shadow-xl overflow-hidden">
                    <!-- Image Slider -->
                    <div class="relative group">
                        <div id="slider" class="w-full h-96 md:h-[500px] relative overflow-hidden rounded-t-2xl">
                            @php
                            $allPhotos = [];
                            foreach($post->galery as $galeri) {
                            foreach($galeri->foto as $foto) {
                            $allPhotos[] = $foto;
                            }
                            }
                            @endphp
                            @forelse($allPhotos as $index => $foto)
                            <div class="absolute inset-0 transition-opacity duration-700 ease-in-out opacity-0 {{ $index === 0 ? 'opacity-100' : '' }}">
                                <img src="{{ $foto->file }}"
                                    class="w-full h-full object-cover"
                                    alt="{{ $foto->judul ?? 'Foto Dokumentasi' }}"
                                    loading="lazy">
                                <div class="absolute bottom-0 left-0 right-0 bg-gradient-to-t from-black/60 to-transparent p-6">
                                    <p class="text-white font-semibold text-lg">{{ $foto->judul ?? 'Foto Dokumentasi' }}</p>
                                    @if($foto->isi)
                                    <p class="text-white/80 text-sm mt-1">{{ $foto->isi }}</p>
                                    @endif
                                </div>
                            </div>
                            @empty
                            <div class="w-full h-full flex items-center justify-center bg-gray-100">
                                <p class="text-gray-500">Tidak ada foto dalam album ini</p>
                            </div>
                            @endforelse

                        </div>

                        <!-- Navigation Buttons -->
                        @if(count($allPhotos) > 1)
                        <button id="prev" class="absolute left-4 top-1/2 -translate-y-1/2 bg-black/50 hover:bg-black/70 text-white rounded-full p-3 backdrop-blur-sm transition-all duration-300 opacity-0 group-hover:opacity-100 transform -translate-x-2 group-hover:translate-x-0">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" />
                            </svg>
                        </button>
                        <button id="next" class="absolute right-4 top-1/2 -translate-y-1/2 bg-black/50 hover:bg-black/70 text-white rounded-full p-3 backdrop-blur-sm transition-all duration-300 opacity-0 group-hover:opacity-100 transform translate-x-2 group-hover:translate-x-0">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                            </svg>
                        </button>
                        @endif

                        <!-- Slide Counter -->
                        @if(count($allPhotos) > 1)
                        <div class="absolute top-4 right-4 bg-black/50 text-white px-3 py-1 rounded-full text-sm backdrop-blur-sm">
                            <span id="current-slide">1</span> / <span id="total-slides">{{ count($allPhotos) }}</span>
                        </div>
                        @endif
                    </div>

                    <!-- Thumbnail Gallery -->
                    @if(count($allPhotos) > 1)
                    <div class="p-6 border-t border-gray-100">
                        <h3 class="font-semibold text-gray-800 mb-4">Semua Foto</h3>
                        <div class="grid grid-cols-4 md:grid-cols-6 gap-3 max-h-40 overflow-y-auto">
                            @foreach($allPhotos as $index => $foto)
                            <button class="thumbnail-btn aspect-square rounded-lg overflow-hidden border-2 border-transparent hover:border-primary transition-all duration-300 {{ $index === 0 ? 'border-primary ring-2 ring-primary/20' : '' }}"
                                data-index="{{ $index }}">
                                <img src="{{ $foto->file }}"
                                    class="w-full h-full object-cover hover:scale-110 transition duration-300"
                                    alt="Thumbnail {{ $index + 1 }}"
                                    loading="lazy">
                            </button>
                            @endforeach
                        </div>
                    </div>
                    @endif
                </div>

                <!-- Album Description -->
                <div class="mt-8 bg-white rounded-2xl shadow-lg p-8">
                    <h2 class="text-2xl font-bold text-gray-800 mb-4">Tentang Album</h2>
                    <div class="prose max-w-none text-gray-600 leading-relaxed">
                        <p class="text-lg">{{ $post->isi ?? 'Album ini berisi kumpulan foto dokumentasi kegiatan SMKN 4 Bogor. Setiap foto menceritakan momen-momen berharga dalam perjalanan pendidikan kami.' }}</p>
                    </div>
                </div>
            </div>

            <!-- Sidebar -->
            <div class="lg:col-span-1 space-y-6">
                <!-- Like Section -->
                <div class="bg-white rounded-2xl shadow-lg p-6 text-center">
                    <h3 class="font-semibold text-gray-800 mb-4">Sukai Album Ini</h3>

                    @auth
                    <button id="like-btn"
                        data-id="{{ $post->id }}"
                        class="w-full flex items-center justify-center space-x-3 px-6 py-4 bg-gradient-to-r from-primary to-primary-dark text-white rounded-xl font-semibold hover:shadow-lg transition-all duration-300 transform hover:-translate-y-1">
                        <svg id="like-icon" class="w-6 h-6" fill="{{ $post->likes->where('user_id', auth()->id())->count() > 0 ? 'currentColor' : 'none' }}" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z" />
                        </svg>
                        <span>Suka</span>
                        <span id="like-count" class="bg-white/20 px-2 py-1 rounded-full text-sm">{{ $post->likes->count() }}</span>
                    </button>
                    @else
                    <div class="bg-gray-50 rounded-xl p-4">
                        <p class="text-gray-600 text-sm mb-3">Login untuk menyukai album ini</p>
                        <a href="{{ route('login') }}" class="block w-full bg-primary hover:bg-primary-dark text-white py-2 rounded-lg font-semibold transition duration-300">
                            Login Sekarang
                        </a>
                    </div>
                    @endauth
                </div>

                <!-- Comments Section -->
                <div class="bg-white rounded-2xl shadow-lg overflow-hidden">
                    <div class="p-6 border-b border-gray-100">
                        <h3 class="font-semibold text-gray-800 flex items-center">
                            <svg class="w-5 h-5 mr-2 text-primary" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-5l-5 5v-5z" />
                            </svg>
                            Komentar
                            <span class="ml-2 bg-gray-100 text-gray-600 px-2 py-1 rounded-full text-sm">
                                {{ $post->comments->count() }}
                            </span>
                        </h3>
                    </div>

                    <!-- Comments List -->
                    <div class="max-h-96 overflow-y-auto p-4 space-y-4">
                        @forelse($post->comments as $comment)
                        <div class="bg-gray-50 rounded-xl p-4">
                            <div class="flex items-start space-x-3">
                                <div class="w-8 h-8 bg-primary rounded-full flex items-center justify-center text-white text-sm font-semibold">
                                    {{ substr($comment->user->name ?? 'G', 0, 1) }}
                                </div>
                                <div class="flex-1">
                                    <p class="font-semibold text-gray-800 text-sm">{{ $comment->user->name ?? 'Guest' }}</p>
                                    <p class="text-gray-600 text-sm mt-1">{{ $comment->isi }}</p>
                                    <p class="text-gray-400 text-xs mt-2">{{ $comment->created_at->diffForHumans() }}</p>
                                </div>
                            </div>
                        </div>
                        @empty
                        <div class="text-center py-8">
                            <svg class="w-12 h-12 text-gray-300 mx-auto mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-5l-5 5v-5z" />
                            </svg>
                            <p class="text-gray-500 text-sm">Belum ada komentar</p>
                        </div>
                        @endforelse
                    </div>

                    <!-- Comment Form -->
                    @auth
                    <div class="p-4 border-t border-gray-100">
                        <form action="{{ route('guest.galeri.comment', $post->id) }}" method="POST" class="space-y-3">
                            @csrf
                            <textarea name="isi" rows="3"
                                class="w-full px-4 py-3 border border-gray-200 rounded-xl focus:ring-2 focus:ring-primary focus:border-transparent transition duration-300 resize-none"
                                placeholder="Tulis komentar Anda..." required></textarea>
                            <button type="submit"
                                class="w-full bg-primary hover:bg-primary-dark text-white py-3 rounded-xl font-semibold transition duration-300 transform hover:-translate-y-1">
                                Kirim Komentar
                            </button>
                        </form>
                    </div>
                    @else
                    <div class="p-4 border-t border-gray-100 text-center">
                        <p class="text-gray-600 text-sm mb-3">Login untuk menambahkan komentar</p>
                        <a href="{{ route('login') }}" class="block w-full bg-gray-100 hover:bg-gray-200 text-gray-700 py-2 rounded-lg font-semibold transition duration-300">
                            Login untuk Berkomentar
                        </a>
                    </div>
                    @endauth
                </div>

                <!-- Share Section -->
                <div class="bg-white rounded-2xl shadow-lg p-6">
                    <h3 class="font-semibold text-gray-800 mb-4">Bagikan Album</h3>
                    <div class="flex space-x-3">
                        <button class="flex-1 bg-blue-600 hover:bg-blue-700 text-white py-2 rounded-lg transition duration-300 transform hover:-translate-y-1">
                            Facebook
                        </button>
                        <button class="flex-1 bg-pink-600 hover:bg-pink-700 text-white py-2 rounded-lg transition duration-300 transform hover:-translate-y-1">
                            Instagram
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Related Albums -->
@if($relatedAlbums && $relatedAlbums->count() > 0)
<section class="py-16 bg-white">
    <div class="max-w-7xl mx-auto px-4">
        <h2 class="text-3xl font-bold text-gray-800 mb-8 text-center">Album Lainnya</h2>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            @foreach($relatedAlbums->take(3) as $related)
            <a href="{{ route('guest.galeri.show', $related->id) }}" class="group">
                <div class="bg-white rounded-2xl shadow-lg overflow-hidden transition-all duration-500 hover:shadow-xl hover:-translate-y-2">
                    <div class="h-48 overflow-hidden">
                        @php
                        $relatedPhoto = $related->galery->first()?->foto->first();
                        @endphp
                        <img src="{{ $relatedPhoto ? $relatedPhoto->file : asset('images/default-album.jpg') }}"
                            class="w-full h-full object-cover transition duration-700 group-hover:scale-110"
                            alt="{{ $related->judul }}"
                            loading="lazy">
                    </div>
                    <div class="p-6">
                        <h3 class="font-bold text-lg text-gray-800 mb-2 group-hover:text-primary transition duration-300">
                            {{ $related->judul }}
                        </h3>
                        <p class="text-gray-600 text-sm line-clamp-2">{{ $related->isi ?? 'Album dokumentasi' }}</p>
                    </div>
                </div>
            </a>
            @endforeach
        </div>
    </div>
</section>
@endif

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const slides = document.querySelectorAll('#slider > div');
        const thumbnails = document.querySelectorAll('.thumbnail-btn');
        const prevBtn = document.getElementById('prev');
        const nextBtn = document.getElementById('next');
        const currentSlideEl = document.getElementById('current-slide');
        const totalSlidesEl = document.getElementById('total-slides');

        let currentSlide = 0;
        const totalSlides = slides.length;
        let slideInterval;

        // Initialize
        if (totalSlidesEl) totalSlidesEl.textContent = totalSlides;
        updateSlideCounter();

        function showSlide(index) {
            slides.forEach(slide => slide.classList.remove('opacity-100'));
            slides.forEach(slide => slide.classList.add('opacity-0'));

            slides[index].classList.remove('opacity-0');
            slides[index].classList.add('opacity-100');

            // Update thumbnails
            thumbnails.forEach(thumb => thumb.classList.remove('border-primary', 'ring-2', 'ring-primary/20'));
            if (thumbnails[index]) {
                thumbnails[index].classList.add('border-primary', 'ring-2', 'ring-primary/20');
            }

            currentSlide = index;
            updateSlideCounter();
        }

        function nextSlide() {
            const newIndex = (currentSlide + 1) % totalSlides;
            showSlide(newIndex);
        }

        function prevSlide() {
            const newIndex = (currentSlide - 1 + totalSlides) % totalSlides;
            showSlide(newIndex);
        }

        function updateSlideCounter() {
            if (currentSlideEl) {
                currentSlideEl.textContent = currentSlide + 1;
            }
        }

        // Auto slide if more than 1 image
        if (totalSlides > 1) {
            slideInterval = setInterval(nextSlide, 5000);
        }

        // Event listeners
        if (prevBtn) {
            prevBtn.addEventListener('click', () => {
                prevSlide();
                resetInterval();
            });
        }

        if (nextBtn) {
            nextBtn.addEventListener('click', () => {
                nextSlide();
                resetInterval();
            });
        }

        // Thumbnail click
        thumbnails.forEach(thumb => {
            thumb.addEventListener('click', () => {
                const index = parseInt(thumb.getAttribute('data-index'));
                showSlide(index);
                resetInterval();
            });
        });

        function resetInterval() {
            if (totalSlides > 1) {
                clearInterval(slideInterval);
                slideInterval = setInterval(nextSlide, 5000);
            }
        }

        // Like functionality
        const likeBtn = document.getElementById('like-btn');
        if (likeBtn) {
            likeBtn.addEventListener('click', async function() {
                const postId = this.dataset.id;
                const likeCount = document.getElementById('like-count');
                const likeIcon = document.getElementById('like-icon');

                try {
                    const response = await fetch(`/galeri/${postId}/like`, {
                        method: 'POST',
                        headers: {
                            'X-CSRF-TOKEN': '{{ csrf_token() }}',
                            'Accept': 'application/json',
                        },
                    });

                    const data = await response.json();
                    let count = parseInt(likeCount.textContent);

                    if (data.status === 'liked') {
                        likeCount.textContent = count + 1;
                        likeIcon.setAttribute('fill', 'currentColor');
                        this.classList.add('scale-105');
                        setTimeout(() => this.classList.remove('scale-105'), 200);
                    } else if (data.status === 'unliked') {
                        likeCount.textContent = count - 1;
                        likeIcon.setAttribute('fill', 'none');
                    }
                } catch (error) {
                    console.error('Error:', error);
                }
            });
        }

        // Keyboard navigation
        document.addEventListener('keydown', (e) => {
            if (e.key === 'ArrowLeft') {
                prevSlide();
                resetInterval();
            } else if (e.key === 'ArrowRight') {
                nextSlide();
                resetInterval();
            }
        });
    });
</script>

<style>
    .line-clamp-2 {
        display: -webkit-box;
        -webkit-line-clamp: 2;
        -webkit-box-orient: vertical;
        overflow: hidden;
    }

    /* Custom scrollbar for comments */
    .max-h-96::-webkit-scrollbar {
        width: 6px;
    }

    .max-h-96::-webkit-scrollbar-track {
        background: #f1f1f1;
        border-radius: 3px;
    }

    .max-h-96::-webkit-scrollbar-thumb {
        background: #c1c1c1;
        border-radius: 3px;
    }

    .max-h-96::-webkit-scrollbar-thumb:hover {
        background: #a8a8a8;
    }
</style>

@endsection