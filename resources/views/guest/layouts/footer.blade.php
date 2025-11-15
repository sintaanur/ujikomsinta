{{-- Footer --}}
<footer class="bg-gradient-to-br from-primary-dark via-primary to-primary-light text-white mt-20">
    <!-- Wave Divider -->
    <div class="relative -top-1">
        <svg class="w-full h-12" viewBox="0 0 1200 120" preserveAspectRatio="none">
            <path d="M0,0V46.29c47.79,22.2,103.59,32.17,158,28,70.36-5.37,136.33-33.31,206.8-37.5C438.64,32.43,512.34,53.67,583,72.05c69.27,18,138.3,24.88,209.4,13.08,36.15-6,69.85-17.84,104.45-29.34C989.49,25,1113-14.29,1200,52.47V0Z" opacity=".25" class="fill-current text-primary-dark"></path>
            <path d="M0,0V15.81C13,36.92,27.64,56.86,47.69,72.05,99.41,111.27,165,111,224.58,91.58c31.15-10.15,60.09-26.07,89.67-39.8,40.92-19,84.73-46,130.83-49.67,36.26-2.85,70.9,9.42,98.6,31.56,31.77,25.39,62.32,62,103.63,73,40.44,10.79,81.35-6.69,119.13-24.28s75.16-39,116.92-43.05c59.73-5.85,113.28,22.88,168.9,38.84,30.2,8.66,59,6.17,87.09-7.5,22.43-10.89,48-26.93,60.65-49.24V0Z" opacity=".5" class="fill-current text-primary"></path>
            <path d="M0,0V5.63C149.93,59,314.09,71.32,475.83,42.57c43-7.64,84.23-20.12,127.61-26.46,59-8.63,112.48,12.24,165.56,35.4C827.93,77.22,886,95.24,951.2,90c86.53-7,172.46-45.71,248.8-84.81V0Z" class="fill-current text-primary-light"></path>
        </svg>
    </div>

    <div class="container mx-auto px-6 py-12">
        <!-- Main Footer Content -->
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 mb-12">

            {{-- Brand & Description --}}
            <div class="lg:col-span-4">
                <!-- School Logo & Name -->
                <div class="flex items-center mb-6">
                    <div class="w-12 h-12 bg-white/20 rounded-xl flex items-center justify-center backdrop-blur-sm border border-white/30 mr-4">
                        <svg class="w-6 h-6 text-white" fill="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                            <path d="M12 14l9-5-9-5-9 5 9 5z" />
                            <path d="M12 14l6.16-3.422a12.083 12.083 0 01.665 6.479A11.952 11.952 0 0012 20.055a11.952 11.952 0 00-6.824-2.998 12.078 12.078 0 01.665-6.479L12 14z" />
                        </svg>
                    </div>
                    <div>
                        <h3 class="text-2xl font-bold">SMKN 4 BOGOR</h3>
                        <p class="text-white/70 text-sm">Sekolah Unggulan Berwawasan Global</p>
                    </div>
                </div>

                <p class="text-white/80 leading-relaxed mb-6 max-w-md">
                    Sekolah Menengah Kejuruan Negeri 4 Bogor - Mewujudkan pendidikan berkualitas, berkarakter,
                    dan berwawasan lingkungan untuk mencetak generasi unggul siap kerja.
                </p>

                {{-- Social Media --}}
                <div class="flex space-x-3">
                    <a href="#" class="group w-12 h-12 flex items-center justify-center bg-white/10 rounded-xl backdrop-blur-sm border border-white/20 hover:bg-white hover:text-primary transition-all duration-300 transform hover:-translate-y-1">
                        <i class="fab fa-facebook-f text-lg group-hover:scale-110 transition-transform"></i>
                    </a>
                    <a href="#" class="group w-12 h-12 flex items-center justify-center bg-white/10 rounded-xl backdrop-blur-sm border border-white/20 hover:bg-white hover:text-primary transition-all duration-300 transform hover:-translate-y-1">
                        <i class="fab fa-instagram text-lg group-hover:scale-110 transition-transform"></i>
                    </a>
                    <a href="#" class="group w-12 h-12 flex items-center justify-center bg-white/10 rounded-xl backdrop-blur-sm border border-white/20 hover:bg-white hover:text-primary transition-all duration-300 transform hover:-translate-y-1">
                        <i class="fab fa-youtube text-lg group-hover:scale-110 transition-transform"></i>
                    </a>
                    <a href="#" class="group w-12 h-12 flex items-center justify-center bg-white/10 rounded-xl backdrop-blur-sm border border-white/20 hover:bg-white hover:text-primary transition-all duration-300 transform hover:-translate-y-1">
                        <i class="fab fa-whatsapp text-lg group-hover:scale-110 transition-transform"></i>
                    </a>
                </div>
            </div>

            {{-- Quick Links --}}
            <div class="lg:col-span-2">
                <h4 class="text-lg font-semibold mb-6 text-white flex items-center">
                    <div class="w-2 h-2 bg-accent rounded-full mr-3"></div>
                    Menu Cepat
                </h4>
                <ul class="space-y-3">
                    <li>
                        <a href="{{ route('guest.home') }}" class="flex items-center text-white/70 hover:text-white hover:translate-x-2 transition-all duration-300 group">
                            <i class="fas fa-chevron-right text-xs mr-3 group-hover:text-accent"></i>
                            Beranda
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('guest.galeri.index') }}" class="flex items-center text-white/70 hover:text-white hover:translate-x-2 transition-all duration-300 group">
                            <i class="fas fa-chevron-right text-xs mr-3 group-hover:text-accent"></i>
                            Galeri
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('guest.berita.index') }}" class="flex items-center text-white/70 hover:text-white hover:translate-x-2 transition-all duration-300 group">
                            <i class="fas fa-chevron-right text-xs mr-3 group-hover:text-accent"></i>
                            Berita
                        </a>
                    </li>
                    <li>
                        <a href="#" class="flex items-center text-white/70 hover:text-white hover:translate-x-2 transition-all duration-300 group">
                            <i class="fas fa-chevron-right text-xs mr-3 group-hover:text-accent"></i>
                            Jurusan
                        </a>
                    </li>
                    <li>
                        <a href="#" class="flex items-center text-white/70 hover:text-white hover:translate-x-2 transition-all duration-300 group">
                            <i class="fas fa-chevron-right text-xs mr-3 group-hover:text-accent"></i>
                            Kontak
                        </a>
                    </li>
                </ul>
            </div>

            {{-- Contact Info --}}
            <div class="lg:col-span-3">
                <h4 class="text-lg font-semibold mb-6 text-white flex items-center">
                    <div class="w-2 h-2 bg-accent rounded-full mr-3"></div>
                    Kontak Kami
                </h4>
                <ul class="space-y-4">
                    <li class="flex items-start">
                        <div class="w-10 h-10 bg-white/10 rounded-lg flex items-center justify-center mr-4 mt-1 flex-shrink-0">
                            <i class="fas fa-map-marker-alt text-accent"></i>
                        </div>
                        <div>
                            <p class="font-medium">Alamat</p>
                            <p class="text-white/70 text-sm">Jl. Raya Tajur No. 33, Bogor, Jawa Barat</p>
                        </div>
                    </li>
                    <li class="flex items-center">
                        <div class="w-10 h-10 bg-white/10 rounded-lg flex items-center justify-center mr-4 flex-shrink-0">
                            <i class="fas fa-phone text-accent"></i>
                        </div>
                        <div>
                            <p class="font-medium">Telepon</p>
                            <p class="text-white/70 text-sm">(0251) 8321674</p>
                        </div>
                    </li>
                    <li class="flex items-center">
                        <div class="w-10 h-10 bg-white/10 rounded-lg flex items-center justify-center mr-4 flex-shrink-0">
                            <i class="fas fa-envelope text-accent"></i>
                        </div>
                        <div>
                            <p class="font-medium">Email</p>
                            <p class="text-white/70 text-sm">info@smkn4bogor.sch.id</p>
                        </div>
                    </li>
                    <li class="flex items-center">
                        <div class="w-10 h-10 bg-white/10 rounded-lg flex items-center justify-center mr-4 flex-shrink-0">
                            <i class="fas fa-clock text-accent"></i>
                        </div>
                        <div>
                            <p class="font-medium">Jam Operasional</p>
                            <p class="text-white/70 text-sm">Senin - Jumat: 07.00 - 16.00</p>
                        </div>
                    </li>
                </ul>
            </div>

            {{-- Location Map --}}
            <div class="lg:col-span-3">
                <h4 class="text-lg font-semibold mb-6 text-white flex items-center">
                    <div class="w-2 h-2 bg-accent rounded-full mr-3"></div>
                    Lokasi Kami
                </h4>

                <!-- Map Container -->
                <div class="bg-white/10 rounded-2xl overflow-hidden backdrop-blur-sm border border-white/20 mb-4 group hover:shadow-2xl transition-all duration-500">
                    <div class="h-48 relative overflow-hidden">
                        <iframe
                            src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3963.049839558919!2d106.8246939!3d-6.640733399999999!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2e69c8b16ee07ef5%3A0x14ab253dd267de49!2sSMK%20Negeri%204%20Bogor%20(Nebrazka)!5e0!3m2!1sid!2sid!4v1762585382000!5m2!1sid!2sid"
                            width="100%"
                            height="100%"
                            style="border:0;"
                            allowfullscreen=""
                            loading="lazy"
                            referrerpolicy="no-referrer-when-downgrade"
                            class="filter grayscale group-hover:grayscale-0 transition-all duration-500">
                        </iframe>

                        <!-- Map Overlay Effect -->
                        <div class="absolute inset-0 bg-gradient-to-t from-primary/20 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-500"></div>
                    </div>
                </div>

                <a href="https://goo.gl/maps/JzGTCfet1brPD44Ar" target="_blank"
                    class="inline-flex items-center justify-center w-full bg-white/10 hover:bg-white/20 backdrop-blur-sm border border-white/20 text-white py-3 px-4 rounded-xl transition-all duration-300 transform hover:-translate-y-1 group">
                    <i class="fas fa-external-link-alt mr-2 group-hover:text-accent"></i>
                    <span>Buka di Google Maps</span>
                </a>
            </div>
        </div>

        <!-- Newsletter Section -->
        <div class="border-t border-white/20 pt-8 mb-8">
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-8 items-center">
                <div>
                    <h4 class="text-xl font-semibold mb-2">Tetap Terhubung dengan Kami</h4>
                    <p class="text-white/70">Dapatkan informasi terbaru tentang kegiatan sekolah dan berita penting langsung ke email Anda.</p>
                </div>
                <div class="flex flex-col sm:flex-row gap-3">
                    <input
                        type="email"
                        placeholder="Masukkan email Anda"
                        class="flex-1 bg-white/10 backdrop-blur-sm border border-white/20 rounded-xl px-4 py-3 text-white placeholder-white/50 focus:outline-none focus:ring-2 focus:ring-accent focus:border-transparent">
                    <button class="bg-accent hover:bg-accent-dark text-primary-dark font-semibold px-6 py-3 rounded-xl transition-all duration-300 transform hover:-translate-y-1 hover:shadow-lg">
                        Berlangganan
                    </button>
                </div>
            </div>
        </div>
    </div>

    {{-- Copyright & Bottom Bar --}}
    <div class="border-t border-white/20">
        <div class="container mx-auto px-6 py-6">
            <div class="flex flex-col md:flex-row justify-between items-center space-y-4 md:space-y-0">
                {{-- Copyright --}}
                <div class="text-white/70 text-sm">
                    &copy; {{ date('Y') }} <span class="text-white font-semibold">SMKN 4 Bogor</span>. Semua hak dilindungi.
                </div>

                {{-- Additional Links --}}
                <div class="flex flex-wrap justify-center gap-6 text-sm">
                    <a href="#" class="text-white/70 hover:text-white transition-colors duration-300">Kebijakan Privasi</a>
                    <a href="#" class="text-white/70 hover:text-white transition-colors duration-300">Syarat & Ketentuan</a>
                    <a href="#" class="text-white/70 hover:text-white transition-colors duration-300">Peta Situs</a>
                </div>

                {{-- Developed By --}}
                <div class="text-white/50 text-sm">
                    Dibangun dengan <i class="fas fa-heart text-red-400 mx-1"></i> untuk Pendidikan
                </div>
            </div>
        </div>
    </div>

    <!-- Back to Top Button -->
    <button onclick="scrollToTop()"
        class="fixed bottom-6 right-6 w-12 h-12 bg-accent hover:bg-accent-dark text-primary-dark rounded-full shadow-lg flex items-center justify-center transition-all duration-300 transform hover:scale-110 hover:-translate-y-1 z-50"
        id="backToTop">
        <i class="fas fa-chevron-up"></i>
    </button>
</footer>

<script>
    // Back to Top Functionality
    function scrollToTop() {
        window.scrollTo({
            top: 0,
            behavior: 'smooth'
        });
    }

    // Show/hide back to top button based on scroll position
    window.addEventListener('scroll', function() {
        const backToTop = document.getElementById('backToTop');
        if (window.scrollY > 300) {
            backToTop.classList.remove('opacity-0', 'invisible');
            backToTop.classList.add('opacity-100', 'visible');
        } else {
            backToTop.classList.remove('opacity-100', 'visible');
            backToTop.classList.add('opacity-0', 'invisible');
        }
    });

    // Initialize back to top button state
    document.addEventListener('DOMContentLoaded', function() {
        const backToTop = document.getElementById('backToTop');
        backToTop.classList.add('opacity-0', 'invisible');
    });
</script>

<style>
    /* Custom scrollbar for webkit browsers */
    ::-webkit-scrollbar {
        width: 8px;
    }

    ::-webkit-scrollbar-track {
        background: #1e3a8a;
    }

    ::-webkit-scrollbar-thumb {
        background: #f4d35e;
        border-radius: 4px;
    }

    ::-webkit-scrollbar-thumb:hover {
        background: #e3be42;
    }
</style>