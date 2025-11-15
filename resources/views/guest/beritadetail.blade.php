@extends('guest.layouts.app')

@section('title', $post->judul . ' - SMKN 4 Bogor')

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

    <div class="relative max-w-6xl mx-auto px-4">
        <!-- Breadcrumb -->
        <nav class="flex items-center space-x-2 text-sm text-white/80 mb-8">
            <a href="{{ route('guest.home') }}" class="hover:text-white transition duration-300">Beranda</a>
            <span class="text-white/50">›</span>
            <a href="{{ route('guest.berita.index') }}" class="hover:text-white transition duration-300">Berita</a>
            <span class="text-white/50">›</span>
            <span class="text-white font-semibold truncate">{{ Str::limit($post->judul, 50) }}</span>
        </nav>

        <!-- Article Header -->
        <div class="text-center text-white">
            <!-- Category & Date -->
            <div class="flex flex-wrap justify-center items-center gap-4 mb-6">
                @if($post->kategori)
                <span class="bg-accent text-primary-dark px-4 py-2 rounded-xl font-semibold text-sm">
                    {{ $post->kategori->judul }}
                </span>
                @endif
                <div class="flex items-center space-x-4 text-white/80">
                    <div class="flex items-center">
                        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                        </svg>
                        {{ $post->created_at->translatedFormat('d F Y') }}
                    </div>
                    <div class="flex items-center">
                        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                        {{ $post->created_at->diffForHumans() }}
                    </div>
                </div>
            </div>

            <!-- Title -->
            <h1 class="text-3xl md:text-5xl font-bold mb-6 leading-tight max-w-4xl mx-auto">
                {{ $post->judul }}
            </h1>

            <!-- Author & Stats -->
            <div class="flex flex-wrap justify-center items-center gap-6 text-white/80">
                <div class="flex items-center">
                    <div class="w-8 h-8 bg-white/20 rounded-full flex items-center justify-center mr-3">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                        </svg>
                    </div>
                    <span>Oleh {{ $post->petugas->username ?? 'Admin SMKN 4 Bogor' }}</span>
                </div>
                <div class="flex items-center space-x-4">
                    <div class="flex items-center">
                        <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                        </svg>
                        <span>{{ rand(150, 500) }}x dilihat</span>
                    </div>
                </div>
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

<!-- Main Content -->
<section class="py-12 bg-gray-50">
    <div class="max-w-6xl mx-auto px-4">
        <div class="grid grid-cols-1 lg:grid-cols-4 gap-8">
            <!-- Article Content -->
            <div class="lg:col-span-3">
                <article class="bg-white rounded-2xl shadow-xl overflow-hidden">
                    <!-- Featured Image -->
                    @if($post->gambar)
                    <div class="relative h-80 md:h-96 overflow-hidden">
                        <img src="{{ $post->gambar }}" 
                             alt="{{ $post->judul }}"
                             class="w-full h-full object-cover transition duration-700 hover:scale-105"
                             loading="lazy">
                        <div class="absolute inset-0 bg-gradient-to-t from-black/20 to-transparent"></div>
                    </div>
                    @endif

                    <!-- Content -->
                    <div class="p-8 md:p-12">
                        <div class="prose prose-lg max-w-none text-gray-700 leading-relaxed">
                            {!! $post->isi !!}
                        </div>

                        <!-- Like Section -->
                        <div class="mt-12 pt-8 border-t border-gray-100">
                            <div class="flex flex-col sm:flex-row items-center justify-between gap-6">
                                @auth('web')
                                <button id="likeBtn"
                                    data-post-id="{{ $post->id }}"
                                    class="group flex items-center space-x-3 px-8 py-4 bg-gradient-to-r from-primary to-primary-dark text-white rounded-xl font-semibold transition-all duration-300 transform hover:-translate-y-1 hover:shadow-lg">
                                    <svg id="heartIcon" 
                                         class="w-6 h-6 transition-all duration-300 {{ auth()->user()->likes->where('post_id', $post->id)->count() ? 'scale-110 fill-current' : '' }}"
                                         fill="{{ auth()->user()->likes->where('post_id', $post->id)->count() ? 'currentColor' : 'none' }}" 
                                         stroke="currentColor" 
                                         viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z" />
                                    </svg>
                                    <span>Suka Berita Ini</span>
                                    <span id="likeCount" class="bg-white/20 px-3 py-1 rounded-full text-sm font-bold">
                                        {{ $post->likes->count() }}
                                    </span>
                                </button>
                                @else
                                <div class="text-center sm:text-left">
                                    <p class="text-gray-600 mb-3">Login untuk menyukai berita ini</p>
                                    <a href="{{ route('login') }}" 
                                       class="inline-flex items-center bg-primary hover:bg-primary-dark text-white px-6 py-3 rounded-lg font-semibold transition duration-300">
                                        Login Sekarang
                                    </a>
                                </div>
                                @endauth

                                <!-- Share Buttons -->
                                <div class="flex items-center space-x-4">
                                    <span class="text-gray-600 font-medium">Bagikan:</span>
                                    <div class="flex space-x-3">
                                        <button class="w-10 h-10 bg-blue-600 hover:bg-blue-700 text-white rounded-full flex items-center justify-center transition duration-300 transform hover:-translate-y-1">
                                            <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24">
                                                <path d="M24 12.073c0-6.627-5.373-12-12-12s-12 5.373-12 12c0 5.99 4.388 10.954 10.125 11.854v-8.385H7.078v-3.47h3.047V9.43c0-3.007 1.792-4.669 4.533-4.669 1.312 0 2.686.235 2.686.235v2.953H15.83c-1.491 0-1.956.925-1.956 1.874v2.25h3.328l-.532 3.47h-2.796v8.385C19.612 23.027 24 18.062 24 12.073z"/>
                                            </svg>
                                        </button>
                                        <button class="w-10 h-10 bg-blue-400 hover:bg-blue-500 text-white rounded-full flex items-center justify-center transition duration-300 transform hover:-translate-y-1">
                                            <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24">
                                                <path d="M23.953 4.57a10 10 0 01-2.825.775 4.958 4.958 0 002.163-2.723 10.016 10.016 0 01-3.127 1.195 4.92 4.92 0 00-8.384 4.482C7.69 8.095 4.067 6.13 1.64 3.162a4.822 4.822 0 00-.666 2.475c0 1.71.87 3.213 2.188 4.096a4.904 4.904 0 01-2.228-.616v.06a4.923 4.923 0 003.946 4.827 4.996 4.996 0 01-2.212.085 4.937 4.937 0 004.604 3.417 9.868 9.868 0 01-6.102 2.105c-.39 0-.779-.023-1.17-.067a13.995 13.995 0 007.557 2.209c9.054 0 13.999-7.496 13.999-13.986 0-.209 0-.42-.015-.63a9.936 9.936 0 002.46-2.543l-.047-.02z"/>
                                            </svg>
                                        </button>
                                        <button class="w-10 h-10 bg-red-600 hover:bg-red-700 text-white rounded-full flex items-center justify-center transition duration-300 transform hover:-translate-y-1">
                                            <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24">
                                                <path d="M12 0C8.74 0 8.333.015 7.053.072 5.775.132 4.905.333 4.14.63c-.789.306-1.459.717-2.126 1.384S.935 3.35.63 4.14C.333 4.905.131 5.775.072 7.053.012 8.333 0 8.74 0 12s.015 3.667.072 4.947c.06 1.277.261 2.148.558 2.913.306.788.717 1.459 1.384 2.126.667.666 1.336 1.079 2.126 1.384.766.296 1.636.499 2.913.558C8.333 23.988 8.74 24 12 24s3.667-.015 4.947-.072c1.277-.06 2.148-.262 2.913-.558.788-.306 1.459-.718 2.126-1.384.666-.667 1.079-1.335 1.384-2.126.296-.765.499-1.636.558-2.913.06-1.28.072-1.687.072-4.947s-.015-3.667-.072-4.947c-.06-1.277-.262-2.149-.558-2.913-.306-.789-.718-1.459-1.384-2.126C21.319 1.347 20.651.935 19.86.63c-.765-.297-1.636-.499-2.913-.558C15.667.012 15.26 0 12 0zm0 2.16c3.203 0 3.585.016 4.85.071 1.17.055 1.805.249 2.227.415.562.217.96.477 1.382.896.419.42.679.819.896 1.381.164.422.36 1.057.413 2.227.057 1.266.07 1.646.07 4.85s-.015 3.585-.074 4.85c-.061 1.17-.256 1.805-.421 2.227-.224.562-.479.96-.899 1.382-.419.419-.824.679-1.38.896-.42.164-1.065.36-2.235.413-1.274.057-1.649.07-4.859.07-3.211 0-3.586-.015-4.859-.074-1.171-.061-1.816-.256-2.236-.421-.569-.224-.96-.479-1.379-.899-.421-.419-.69-.824-.9-1.38-.165-.42-.359-1.065-.42-2.235-.045-1.26-.061-1.649-.061-4.844 0-3.196.016-3.586.061-4.861.061-1.17.255-1.814.42-2.234.21-.57.479-.96.9-1.381.419-.419.81-.689 1.379-.898.42-.166 1.051-.361 2.221-.421 1.275-.045 1.65-.06 4.859-.06l.045.03zm0 3.678c-3.405 0-6.162 2.76-6.162 6.162 0 3.405 2.76 6.162 6.162 6.162 3.405 0 6.162-2.76 6.162-6.162 0-3.405-2.76-6.162-6.162-6.162zM12 16c-2.21 0-4-1.79-4-4s1.79-4 4-4 4 1.79 4 4-1.79 4-4 4zm7.846-10.405c0 .795-.646 1.44-1.44 1.44-.795 0-1.44-.646-1.44-1.44 0-.794.646-1.439 1.44-1.439.793-.001 1.44.645 1.44 1.439z"/>
                                            </svg>
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </article>

                <!-- Comments Section -->
                <div class="mt-8 bg-white rounded-2xl shadow-xl p-8">
                    <div class="flex items-center justify-between mb-8">
                        <h3 class="text-2xl font-bold text-gray-800 flex items-center">
                            <svg class="w-6 h-6 mr-3 text-primary" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-5l-5 5v-5z"/>
                            </svg>
                            Komentar
                            <span class="ml-3 bg-gray-100 text-gray-600 px-3 py-1 rounded-full text-sm font-medium">
                                {{ $post->comments->count() }}
                            </span>
                        </h3>
                    </div>

                    <!-- Comments List -->
                    <div class="space-y-6 mb-8">
                        @forelse($post->comments as $comment)
                        <div class="bg-gray-50 rounded-xl p-6 transition duration-300 hover:bg-gray-100">
                            <div class="flex items-start space-x-4">
                                <div class="w-12 h-12 bg-gradient-to-r from-primary to-primary-dark rounded-full flex items-center justify-center text-white font-semibold text-lg flex-shrink-0">
                                    {{ substr($comment->user->name ?? 'A', 0, 1) }}
                                </div>
                                <div class="flex-1 min-w-0">
                                    <div class="flex items-center justify-between mb-2">
                                        <h4 class="font-semibold text-gray-800 text-lg">
                                            {{ $comment->user->name ?? 'Anonim' }}
                                        </h4>
                                        <span class="text-gray-500 text-sm">
                                            {{ $comment->created_at->diffForHumans() }}
                                        </span>
                                    </div>
                                    <p class="text-gray-700 leading-relaxed">{{ $comment->isi }}</p>
                                </div>
                            </div>
                        </div>
                        @empty
                        <div class="text-center py-12">
                            <svg class="w-16 h-16 text-gray-300 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-5l-5 5v-5z"/>
                            </svg>
                            <p class="text-gray-500 text-lg">Belum ada komentar untuk berita ini</p>
                            <p class="text-gray-400 text-sm mt-2">Jadilah yang pertama berkomentar!</p>
                        </div>
                        @endforelse
                    </div>

                    <!-- Comment Form -->
                    @auth('web')
                    <form action="{{ route('guest.berita.comment', $post->id) }}" method="POST" class="bg-gray-50 rounded-xl p-6">
                        @csrf
                        <h4 class="font-semibold text-gray-800 mb-4 text-lg">Tambah Komentar</h4>
                        <div class="mb-4">
                            <textarea name="isi"
                                rows="4"
                                class="w-full px-4 py-3 border border-gray-200 rounded-xl focus:ring-2 focus:ring-primary focus:border-transparent transition duration-300 resize-none"
                                placeholder="Tulis komentar Anda di sini..."
                                required></textarea>
                        </div>
                        <button type="submit"
                            class="bg-primary hover:bg-primary-dark text-white px-8 py-3 rounded-xl font-semibold transition-all duration-300 transform hover:-translate-y-1 hover:shadow-lg">
                            Kirim Komentar
                        </button>
                    </form>
                    @else
                    <div class="bg-gray-50 rounded-xl p-8 text-center">
                        <svg class="w-16 h-16 text-gray-400 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/>
                        </svg>
                        <h4 class="text-xl font-semibold text-gray-700 mb-2">Login untuk Berkomentar</h4>
                        <p class="text-gray-500 mb-6">Silakan login untuk menambahkan komentar pada berita ini</p>
                        <a href="{{ route('login') }}" 
                           class="inline-flex items-center bg-primary hover:bg-primary-dark text-white px-8 py-3 rounded-xl font-semibold transition duration-300">
                            Login Sekarang
                        </a>
                    </div>
                    @endauth
                </div>
            </div>

            <!-- Sidebar -->
            <div class="lg:col-span-1 space-y-6">
                <!-- Back Button -->
                <a href="{{ route('guest.berita.index') }}"
                    class="group flex items-center justify-center w-full bg-white hover:bg-gray-50 text-gray-700 px-6 py-4 rounded-xl shadow-lg transition-all duration-300 transform hover:-translate-y-1 border border-gray-200">
                    <svg class="w-5 h-5 mr-3 transform group-hover:-translate-x-1 transition duration-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
                    </svg>
                    Kembali ke Berita
                </a>

                <!-- Related News -->
                @if($relatedNews && $relatedNews->count() > 0)
                <div class="bg-white rounded-2xl shadow-lg p-6">
                    <h4 class="font-bold text-gray-800 mb-4 text-lg flex items-center">
                        <svg class="w-5 h-5 mr-2 text-primary" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"/>
                        </svg>
                        Berita Terkait
                    </h4>
                    <div class="space-y-4">
                        @foreach($relatedNews->take(3) as $related)
                        <a href="{{ route('guest.berita.show', $related->id) }}" class="group block">
                            <div class="flex items-start space-x-3 p-3 rounded-lg transition duration-300 hover:bg-gray-50">
                                <div class="w-16 h-16 bg-gray-200 rounded-lg overflow-hidden flex-shrink-0">
                                    <img src="{{ $related->gambar ?? asset('images/default-news.jpg') }}" 
                                         alt="{{ $related->judul }}"
                                         class="w-full h-full object-cover group-hover:scale-110 transition duration-300">
                                </div>
                                <div class="flex-1 min-w-0">
                                    <h5 class="font-semibold text-gray-800 text-sm leading-tight group-hover:text-primary transition duration-300 line-clamp-2">
                                        {{ $related->judul }}
                                    </h5>
                                    <p class="text-gray-500 text-xs mt-1">
                                        {{ $related->created_at->format('d M Y') }}
                                    </p>
                                </div>
                            </div>
                        </a>
                        @endforeach
                    </div>
                </div>
                @endif

            </div>
        </div>
    </div>
</section>

<!-- AJAX script untuk like -->
@auth('web')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const likeBtn = document.getElementById('likeBtn');
    if (likeBtn) {
        likeBtn.addEventListener('click', function() {
            const postId = this.dataset.postId;
            const heartIcon = document.getElementById('heartIcon');
            const likeCount = document.getElementById('likeCount');
            
            fetch(`/berita/${postId}/like`, {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': '{{ csrf_token() }}',
                    'Accept': 'application/json'
                },
            })
            .then(res => res.json())
            .then(data => {
                let count = parseInt(likeCount.textContent);

                if (data.status === 'liked') {
                    likeCount.textContent = count + 1;
                    heartIcon.classList.add('scale-110', 'fill-current');
                    likeBtn.classList.add('bg-gradient-to-r', 'from-red-500', 'to-red-600');
                    
                    // Reset animation
                    setTimeout(() => {
                        heartIcon.classList.remove('scale-110');
                    }, 300);
                } else {
                    likeCount.textContent = count - 1;
                    heartIcon.classList.remove('scale-110', 'fill-current');
                    likeBtn.classList.remove('bg-gradient-to-r', 'from-red-500', 'to-red-600');
                }
            })
            .catch(error => {
                console.error('Error:', error);
            });
        });
    }
});
</script>
@endauth

<style>
.prose {
    max-width: none;
}

.prose p {
    margin-bottom: 1.5em;
    line-height: 1.8;
}

.prose img {
    border-radius: 12px;
    margin: 2em 0;
}

.prose h2 {
    color: #1f2937;
    font-weight: 700;
    font-size: 1.5em;
    margin-top: 2em;
    margin-bottom: 1em;
}

.prose h3 {
    color: #374151;
    font-weight: 600;
    font-size: 1.25em;
    margin-top: 1.5em;
    margin-bottom: 0.75em;
}

.line-clamp-2 {
    display: -webkit-box;
    -webkit-line-clamp: 2;
    -webkit-box-orient: vertical;
    overflow: hidden;
}
</style>

@endsection