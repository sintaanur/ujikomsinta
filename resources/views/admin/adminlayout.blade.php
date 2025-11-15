<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Admin Panel')</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-gray-50 text-gray-800 font-sans antialiased">
    {{-- Mobile Menu Overlay --}}
    <div id="mobileOverlay" class="fixed inset-0 bg-black/50 z-30 md:hidden hidden"></div>

    <div class="flex min-h-screen">
        {{-- Sidebar --}}
        <aside id="sidebar" 
            class="w-64 bg-gradient-to-b from-blue-700 to-blue-800 text-white flex flex-col fixed md:relative transform -translate-x-full md:translate-x-0 transition-transform duration-300 z-40 h-screen">
            
            {{-- Header --}}
            <div class="p-6 border-b border-blue-600">
                <div class="flex items-center justify-between">
                    <div>
                        <h1 class="text-xl font-bold">Admin Panel</h1>
                        <p class="text-sm text-blue-200 mt-1">{{ auth('petugas')->user()->username ?? 'Admin' }}</p>
                    </div>
                    {{-- Close button mobile --}}
                    <button id="closeSidebar" class="md:hidden text-white hover:text-blue-200 p-2 rounded-lg hover:bg-white/10 transition">
                        <i class="bi bi-x-lg text-xl"></i>
                    </button>
                </div>
            </div>

            {{-- Menu --}}
            <nav class="flex-1 px-4 py-6 space-y-2">
                <a href="{{ route('admin.dashboard') }}"
                    class="flex items-center gap-3 px-4 py-3 rounded-xl transition-all duration-200
                    {{ request()->routeIs('admin.dashboard') ? 'bg-white/20 text-white shadow-lg' : 'hover:bg-white/10 hover:shadow-md' }}">
                    <i class="bi bi-house-door text-lg"></i>
                    <span class="font-medium">Dashboard</span>
                </a>

                <a href="{{ route('admin.kategori.index') }}"
                    class="flex items-center gap-3 px-4 py-3 rounded-xl transition-all duration-200
                    {{ request()->routeIs('admin.kategori.*') ? 'bg-white/20 text-white shadow-lg' : 'hover:bg-white/10 hover:shadow-md' }}">
                    <i class="bi bi-folder text-lg"></i>
                    <span class="font-medium">Kategori</span>
                </a>

                <a href="{{ route('admin.galeri.index') }}"
                    class="flex items-center gap-3 px-4 py-3 rounded-xl transition-all duration-200
                    {{ request()->routeIs('admin.galeri.*') ? 'bg-white/20 text-white shadow-lg' : 'hover:bg-white/10 hover:shadow-md' }}">
                    <i class="bi bi-images text-lg"></i>
                    <span class="font-medium">Galeri</span>
                </a>

                <a href="{{ route('admin.posts.index') }}"
                    class="flex items-center gap-3 px-4 py-3 rounded-xl transition-all duration-200
                    {{ request()->routeIs('admin.posts.*') ? 'bg-white/20 text-white shadow-lg' : 'hover:bg-white/10 hover:shadow-md' }}">
                    <i class="bi bi-file-text text-lg"></i>
                    <span class="font-medium">Postingan</span>
                </a>
            </nav>

            {{-- Logout --}}
            <div class="p-4 border-t border-blue-600">
                <form action="{{ route('admin.logout') }}" method="POST">
                    @csrf
                    <button type="submit" 
                        class="w-full flex items-center justify-center gap-2 bg-white/10 hover:bg-white/20 text-white py-3 rounded-xl transition-all duration-200 font-medium">
                        <i class="bi bi-box-arrow-right"></i>
                        Logout
                    </button>
                </form>
            </div>
        </aside>

        {{-- Main Content --}}
        <div class="flex-1 flex flex-col md:ml-0 min-h-screen">
            {{-- Top Bar --}}
            <header class="bg-white shadow-sm border-b border-gray-200 sticky top-0 z-30">
                <div class="flex items-center justify-between p-4">
                    {{-- Mobile Menu Button --}}
                    <button id="menuToggle" class="md:hidden bg-blue-600 text-white hover:bg-blue-700 p-3 rounded-lg shadow transition">
                        <i class="bi bi-list text-xl"></i>
                    </button>

                    {{-- Page Title --}}
                    <div class="flex-1 md:flex-none md:ml-6">
                        <h1 class="text-xl font-bold text-gray-800">@yield('title', 'Dashboard')</h1>
                    </div>

                    {{-- User Info --}}
                    <div class="hidden md:flex items-center gap-3">
                        <div class="text-right">
                            <p class="text-sm font-medium text-gray-800">{{ auth('petugas')->user()->username ?? 'Admin' }}</p>
                            <p class="text-xs text-gray-500">Administrator</p>
                        </div>
                        <div class="w-10 h-10 bg-blue-600 rounded-full flex items-center justify-center text-white font-bold shadow">
                            {{ substr(auth('petugas')->user()->username ?? 'A', 0, 1) }}
                        </div>
                    </div>
                </div>
            </header>

            {{-- Content Area --}}
            <main class="flex-1 p-4 md:p-6 bg-gray-50">
                @yield('content')
            </main>
        </div>
    </div>

    <script>
        // Mobile sidebar toggle
        const menuToggle = document.getElementById('menuToggle');
        const closeSidebar = document.getElementById('closeSidebar');
        const sidebar = document.getElementById('sidebar');
        const mobileOverlay = document.getElementById('mobileOverlay');

        function openSidebar() {
            sidebar.classList.remove('-translate-x-full');
            mobileOverlay.classList.remove('hidden');
            document.body.style.overflow = 'hidden';
        }

        function closeSidebarFunc() {
            sidebar.classList.add('-translate-x-full');
            mobileOverlay.classList.add('hidden');
            document.body.style.overflow = 'auto';
        }

        menuToggle.addEventListener('click', openSidebar);
        closeSidebar.addEventListener('click', closeSidebarFunc);
        mobileOverlay.addEventListener('click', closeSidebarFunc);

        // Close sidebar when clicking on a link (mobile)
        document.querySelectorAll('#sidebar a').forEach(link => {
            link.addEventListener('click', () => {
                if (window.innerWidth < 768) {
                    closeSidebarFunc();
                }
            });
        });

        // Handle window resize
        window.addEventListener('resize', () => {
            if (window.innerWidth >= 768) {
                sidebar.classList.remove('-translate-x-full');
                mobileOverlay.classList.add('hidden');
                document.body.style.overflow = 'auto';
            } else {
                sidebar.classList.add('-translate-x-full');
            }
        });
    </script>
</body>
</html>