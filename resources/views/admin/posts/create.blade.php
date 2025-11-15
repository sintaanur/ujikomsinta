{{-- CREATE FORM --}}
@extends('admin.adminlayout')

@section('title', 'Tambah Data')

@section('content')
<div class="max-w-4xl mx-auto bg-white shadow-lg rounded-lg p-6">
    <div class="flex items-center justify-between mb-6">
        <h2 class="text-2xl font-bold text-gray-800">Tambah @yield('title')</h2>
        <a href="{{ route($routePrefix . '.index') }}"
            class="inline-flex items-center px-4 py-2 bg-gray-100 text-gray-700 rounded-md hover:bg-gray-200 transition">
            ← Kembali
        </a>
    </div>

    <form action="{{ route($routePrefix . '.store') }}" method="POST" enctype="multipart/form-data" class="space-y-4">
        @csrf

        @foreach ($fields as $name => $type)
        <div>
            <label for="{{ $name }}" class="block text-sm font-medium text-gray-700 mb-1">
                {{ ucfirst(str_replace('_', ' ', $name)) }}
            </label>

            @if ($type === 'textarea')
            <textarea id="{{ $name }}" name="{{ $name }}" rows="4"
                class="w-full border border-gray-300 rounded-md px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500"></textarea>
            @elseif ($type === 'file')
            <input type="file" id="{{ $name }}" name="{{ $name }}"
                class="w-full border border-gray-300 rounded-md px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500" />
            @elseif ($type === 'select' && $name === 'kategori_id')
            <select id="kategori_id" name="kategori_id"
                class="w-full border border-gray-300 rounded-md px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                <option value="">-- Pilih Kategori --</option>
                @foreach ($kategori as $kat)
                <option value="{{ $kat->id }}">{{ $kat->judul }}</option>
                @endforeach
            </select>
            @elseif ($type === 'select' && $name === 'status')
            <select id="status" name="status"
                class="w-full border border-gray-300 rounded-md px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                <option value="draft">Draft</option>
                <option value="publish">Publish</option>
            </select>
            @else
            <input type="{{ $type }}" id="{{ $name }}" name="{{ $name }}"
                class="w-full border border-gray-300 rounded-md px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500" />
            @endif
        </div>
        @endforeach

        <div class="flex justify-end space-x-3 pt-4">
            <a href="{{ route($routePrefix . '.index') }}"
                class="px-4 py-2 bg-gray-100 text-gray-700 rounded-md hover:bg-gray-200 transition">
                Batal
            </a>
            <button type="submit"
                class="px-4 py-2 bg-blue-600 text-white rounded-md hover:bg-blue-700 transition">
                Simpan
            </button>
        </div>
    </form>
</div>
@endsection