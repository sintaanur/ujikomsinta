
{{-- TAMBAH FOTO --}}
@extends('admin.adminlayout')

@section('title', 'Tambah Foto')

@section('content')
<div class="flex justify-between items-center mb-6">
    <h2 class="text-2xl font-bold text-gray-800">Tambah Foto untuk Galeri: {{ $galeri->post->judul ?? '-' }}</h2>
    <a href="{{ route('admin.galeri.show', $galeri->id) }}" class="inline-flex items-center px-4 py-2 bg-gray-200 text-gray-700 rounded-lg hover:bg-gray-300 transition">
        <i class="bi bi-arrow-left mr-2"></i> Kembali
    </a>
</div>

<div class="bg-white rounded-xl shadow-lg p-6">
    <form action="{{ route($routePrefix . '.store', $galeri->id) }}" method="POST" enctype="multipart/form-data" class="space-y-6">
        @csrf

        <div>
            <label for="judul" class="block text-sm font-medium text-gray-700 mb-2">Judul (opsional)</label>
            <input type="text" name="judul" id="judul" 
                class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition" 
                value="{{ old('judul') }}"
                placeholder="Masukkan judul foto">
            @error('judul')
                <p class="text-red-500 text-sm mt-2 font-medium">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="files" class="block text-sm font-medium text-gray-700 mb-2">Pilih Foto</label>
            <input type="file" name="files[]" id="files" 
                class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition" 
                multiple
                accept="image/*">
            <p class="text-sm text-gray-500 mt-2">Pilih satu atau beberapa foto sekaligus</p>
            @error('files.*')
                <p class="text-red-500 text-sm mt-2 font-medium">{{ $message }}</p>
            @enderror
        </div>

        <div class="pt-4">
            <button type="submit" class="inline-flex items-center px-6 py-3 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition shadow hover:shadow-md">
                <i class="bi bi-save mr-2"></i> Simpan Foto
            </button>
        </div>
    </form>
</div>
@endsection