{{-- INDEX --}}
@extends('admin.adminlayout')

@section('title', 'Data')

@section('content')
<div class="flex justify-between items-center mb-8">
    <h2 class="text-3xl font-bold text-gray-800">Daftar @yield('title')</h2>
    <a href="{{ route($routePrefix . '.create') }}" 
       class="inline-flex items-center gap-2 bg-blue-600 hover:bg-blue-700 text-white px-5 py-3 rounded-xl shadow-lg hover:shadow-xl transition-all duration-300">
        <i class="bi bi-plus-circle"></i>
        Tambah Data
    </a>
</div>

{{-- Notifikasi sukses --}}
@if (session('success'))
    <div class="mb-6 p-4 rounded-xl bg-green-100 text-green-800 border border-green-300 shadow-sm">
        {{ session('success') }}
    </div>
@endif

<div class="bg-white shadow-2xl rounded-2xl overflow-hidden border border-gray-100">
    <div class="p-6 overflow-x-auto">
        <table class="w-full text-left">
            <thead>
                <tr class="bg-gradient-to-r from-blue-50 to-blue-100 text-gray-700 text-sm font-semibold">
                    <th class="py-4 px-6 border-b border-blue-200">No</th>
                    @foreach ($columns as $col)
                        <th class="py-4 px-6 border-b border-blue-200">{{ ucfirst($col) }}</th>
                    @endforeach
                    <th class="py-4 px-6 border-b border-blue-200 text-center">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($data as $index => $item)
                    <tr class="hover:bg-blue-50 transition-all duration-200 border-b border-gray-100 last:border-b-0">
                        <td class="py-4 px-6 font-medium text-gray-600">{{ $index + 1 }}</td>
                        @foreach ($columns as $col)
                            <td class="py-4 px-6 text-gray-700">{{ $item->$col }}</td>
                        @endforeach
                        <td class="py-4 px-6">
                            <div class="flex justify-center gap-3">
                                <a href="{{ route($routePrefix . '.edit', $item->id) }}" 
                                   class="inline-flex items-center gap-2 bg-blue-500 hover:bg-blue-600 text-white px-4 py-2 rounded-lg shadow hover:shadow-md transition-all duration-200">
                                    <i class="bi bi-pencil-square text-sm"></i>
                                    Edit
                                </a>
                                <form action="{{ route($routePrefix . '.destroy', $item->id) }}" method="POST" 
                                      class="inline-block"
                                      onsubmit="return confirm('Yakin hapus data ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" 
                                        class="inline-flex items-center gap-2 bg-red-500 hover:bg-red-600 text-white px-4 py-2 rounded-lg shadow hover:shadow-md transition-all duration-200">
                                        <i class="bi bi-trash text-sm"></i>
                                        Hapus
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="{{ count($columns) + 2 }}" 
                            class="py-12 text-center text-gray-500">
                            <div class="flex flex-col items-center justify-center">
                                <i class="bi bi-inbox text-4xl text-gray-300 mb-3"></i>
                                <p class="text-lg">Belum ada data.</p>
                            </div>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection