{{-- DETAIL GALERI --}}
@extends('admin.adminlayout')

@section('title', 'Detail Galeri')

@section('content')
<div class="flex items-center justify-between mb-8">
    <h2 class="text-3xl font-bold text-gray-800">@yield('title')</h2>
    <div class="flex space-x-3">
        <a href="{{ route('admin.galeri.index') }}"
           class="inline-flex items-center px-5 py-2.5 bg-gray-100 hover:bg-gray-200 text-gray-700 rounded-xl font-medium transition duration-200">
            <i class="bi bi-arrow-left mr-2"></i> Kembali
        </a>
        <a href="{{ route('admin.foto.create', $galeri->id) }}"
           class="inline-flex items-center px-5 py-2.5 bg-blue-600 hover:bg-blue-700 text-white rounded-xl font-medium shadow hover:shadow-md transition duration-200">
            <i class="bi bi-plus-circle mr-2"></i> Tambah Foto
        </a>
    </div>
</div>

<div class="bg-white shadow-xl rounded-2xl p-8 border border-gray-100">
    <div class="mb-8 p-6 bg-blue-50 rounded-xl border border-blue-100">
        <h3 class="text-xl font-bold text-gray-800 mb-2">Nama Post: {{ $galeri->post->judul ?? '-' }}</h3>
        <div class="flex space-x-6 text-sm">
            <p class="text-gray-600">
                <span class="font-semibold">Posisi:</span> {{ $galeri->position }}
            </p>
            <p class="text-gray-600">
                <span class="font-semibold">Status:</span>
                <span class="{{ $galeri->status ? 'text-green-600 font-bold' : 'text-red-600 font-bold' }}">
                    {{ $galeri->status ? 'Aktif' : 'Nonaktif' }}
                </span>
            </p>
        </div>
    </div>

    {{-- Grid Foto --}}
    <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-6">
        @forelse($galeri->foto as $foto)
            <div class="relative bg-white rounded-xl overflow-hidden shadow-lg hover:shadow-2xl transition-all duration-300 group border border-gray-200">
                <img src="{{ $foto->file }}"
                     alt="{{ $foto->judul ?? 'Foto Galeri' }}"
                     class="w-full h-48 object-cover group-hover:scale-110 transition-transform duration-300">

                <div class="p-4">
                    <p class="text-sm font-medium text-gray-800 truncate">{{ $foto->judul ?? 'Tanpa Judul' }}</p>
                </div>

                <form action="{{ route('admin.foto.destroy', $foto->id) }}"
                      method="POST"
                      class="absolute top-3 right-3">
                    @csrf
                    @method('DELETE')
                    <button type="submit"
                            onclick="return confirm('Yakin hapus foto ini?')"
                            class="bg-white/90 hover:bg-red-500 text-red-500 hover:text-white p-2 rounded-lg transition-all duration-200 shadow-md">
                        <i class="bi bi-trash-fill text-sm"></i>
                    </button>
                </form>
            </div>
        @empty
            <div class="col-span-full text-center py-12">
                <i class="bi bi-image text-4xl text-gray-300 mb-3"></i>
                <p class="text-gray-500 text-lg">Belum ada foto di galeri ini.</p>
            </div>
        @endforelse
    </div>
</div>
@endsection