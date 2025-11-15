{{-- TAMBAH GALERI --}}
@extends('admin.adminlayout')

@section('title', 'Tambah Galeri')

@section('content')
<div class="flex items-center justify-between mb-8">
    <h2 class="text-3xl font-bold text-gray-800">@yield('title')</h2>
    <a href="{{ route($routePrefix . '.index') }}" 
       class="inline-flex items-center px-5 py-2.5 bg-gray-100 hover:bg-gray-200 text-gray-700 rounded-xl font-medium transition duration-200">
        <i class="bi bi-arrow-left mr-2"></i> Kembali
    </a>
</div>

<div class="bg-white shadow-xl rounded-2xl p-8 border border-gray-100">
    <form action="{{ route($routePrefix . '.store') }}" method="POST" class="space-y-6">
        @csrf

        {{-- Pilihan Post --}}
        <div class="space-y-2">
            <label for="post_id" class="block text-sm font-semibold text-gray-700">Pilih Post</label>
            <select name="post_id" id="post_id" required
                    class="w-full border-2 border-gray-200 rounded-xl px-4 py-3 focus:outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-200 transition duration-200">
                <option value="">-- Pilih Post --</option>
                @foreach ($posts as $post)
                    <option value="{{ $post->id }}">{{ $post->judul }}</option>
                @endforeach
            </select>
            @error('post_id')
                <p class="text-red-500 text-sm font-medium mt-1">{{ $message }}</p>
            @enderror
        </div>

        {{-- Posisi --}}
        <div class="space-y-2">
            <label for="position" class="block text-sm font-semibold text-gray-700">Posisi</label>
            <input type="number" name="position" id="position" placeholder="Contoh: 1, 2, 3"
                   class="w-full border-2 border-gray-200 rounded-xl px-4 py-3 focus:outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-200 transition duration-200">
            @error('position')
                <p class="text-red-500 text-sm font-medium mt-1">{{ $message }}</p>
            @enderror
        </div>

        {{-- Status --}}
        <div class="space-y-2">
            <label for="status" class="block text-sm font-semibold text-gray-700">Status</label>
            <select name="status" id="status"
                    class="w-full border-2 border-gray-200 rounded-xl px-4 py-3 focus:outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-200 transition duration-200">
                <option value="1">Aktif</option>
                <option value="0">Nonaktif</option>
            </select>
            @error('status')
                <p class="text-red-500 text-sm font-medium mt-1">{{ $message }}</p>
            @enderror
        </div>

        {{-- Tombol Simpan --}}
        <div class="pt-6">
            <button type="submit"
                    class="inline-flex items-center px-6 py-3 bg-blue-600 hover:bg-blue-700 text-white font-semibold rounded-xl shadow hover:shadow-md transition duration-200">
                <i class="bi bi-save mr-2"></i> Simpan Galeri
            </button>
        </div>
    </form>
</div>
@endsection