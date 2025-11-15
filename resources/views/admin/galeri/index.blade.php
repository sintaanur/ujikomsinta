
{{-- DAFTAR GALERI --}}
@extends('admin.adminlayout')

@section('title', 'Daftar Galeri')

@section('content')
<div class="flex justify-between items-center mb-8">
    <h2 class="text-3xl font-bold text-gray-800">@yield('title')</h2>
    <a href="{{ route($routePrefix . '.create') }}"
       class="inline-flex items-center px-5 py-2.5 bg-blue-600 hover:bg-blue-700 text-white rounded-xl font-medium shadow hover:shadow-md transition duration-200">
        <i class="bi bi-plus-circle mr-2"></i> Tambah Galeri
    </a>
</div>

{{-- Notifikasi sukses --}}
@if (session('success'))
    <div class="mb-6 p-4 bg-green-100 border border-green-400 text-green-700 rounded-xl">
        {{ session('success') }}
    </div>
@endif

{{-- Daftar galeri --}}
<div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-6">
    @forelse ($galeri as $item)
        <div class="bg-white rounded-xl shadow-lg hover:shadow-2xl transition-all duration-300 overflow-hidden relative group border border-gray-200">
            <a href="{{ route($routePrefix . '.show', $item->id) }}" class="block">
                @php
                    $thumb = $item->foto->first()->file ?? null;
                @endphp

                @if ($thumb)
                    <img src="{{ $thumb }}"
                         alt="Thumbnail Galeri"
                         class="h-40 w-full object-cover group-hover:scale-110 transition-transform duration-300">
                @else
                    <div class="h-40 bg-gray-100 flex flex-col items-center justify-center text-gray-400">
                        <i class="bi bi-image text-3xl mb-2"></i>
                        <span class="text-sm">Tidak ada foto</span>
                    </div>
                @endif

                <div class="p-4">
                    <h3 class="text-lg font-bold text-gray-800 mb-2 line-clamp-2">
                        {{ $item->post->judul ?? 'Tanpa Judul' }}
                    </h3>
                    <div class="flex justify-between text-sm text-gray-600">
                        <span>Posisi: {{ $item->position }}</span>
                        <span class="{{ $item->status ? 'text-green-600 font-bold' : 'text-red-600 font-bold' }}">
                            {{ $item->status ? 'Aktif' : 'Nonaktif' }}
                        </span>
                    </div>
                </div>
            </a>

            <form action="{{ route($routePrefix . '.destroy', $item->id) }}"
                  method="POST"
                  class="absolute top-3 right-3">
                @csrf
                @method('DELETE')
                <button type="submit"
                        onclick="return confirm('Yakin hapus galeri ini?')"
                        class="bg-white/90 hover:bg-red-500 text-red-500 hover:text-white p-2 rounded-lg transition-all duration-200 shadow-md">
                    <i class="bi bi-trash text-sm"></i>
                </button>
            </form>
        </div>
    @empty
        <div class="col-span-full text-center py-12">
            <i class="bi bi-inbox text-4xl text-gray-300 mb-3"></i>
            <p class="text-gray-500 text-lg">Belum ada data galeri.</p>
        </div>
    @endforelse
</div>
@endsection