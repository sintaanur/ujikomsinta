
{{-- INDEX/LIST --}}
@extends('admin.adminlayout')

@section('title', 'Daftar Data')

@section('content')
<div class="flex items-center justify-between mb-6">
    <h2 class="text-2xl font-bold text-gray-800">
        Daftar @yield('title')
    </h2>
    <a href="{{ route($routePrefix . '.create') }}" 
       class="inline-flex items-center px-4 py-2 bg-blue-600 text-white rounded-md hover:bg-blue-700 transition">
        + Tambah Data
    </a>
</div>

@if (session('success'))
    <div class="mb-4 p-3 bg-green-100 text-green-700 rounded-md border border-green-300">
        {{ session('success') }}
    </div>
@endif

<div class="bg-white rounded-lg shadow overflow-hidden">
    <div class="overflow-x-auto">
        <table class="min-w-full border border-gray-200">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-4 py-3 text-left text-sm font-semibold text-gray-700 border-b">No</th>
                    @foreach ($columns as $col)
                        <th class="px-4 py-3 text-left text-sm font-semibold text-gray-700 border-b">
                            {{ ucfirst($col) }}
                        </th>
                    @endforeach
                    <th class="px-4 py-3 text-center text-sm font-semibold text-gray-700 border-b">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($posts as $index => $item)
                    <tr class="hover:bg-gray-50">
                        <td class="px-4 py-3 text-sm text-gray-700 border-b">{{ $index + 1 }}</td>
                        @foreach ($columns as $col)
                            <td class="px-4 py-3 text-sm text-gray-700 border-b">
                                @if ($col === 'kategori')
                                    {{ $item->kategori->judul ?? '-' }}
                                @elseif ($col === 'petugas')
                                    {{ $item->petugas->username ?? '-' }}
                                @else
                                    {{ $item->$col }}
                                @endif
                            </td>
                        @endforeach
                        <td class="px-4 py-3 text-center border-b">
                            <div class="flex justify-center gap-2">
                                <a href="{{ route($routePrefix . '.edit', $item->id) }}" 
                                   class="px-3 py-1 bg-yellow-500 text-white rounded hover:bg-yellow-600 transition">
                                    Edit
                                </a>
                                <form action="{{ route($routePrefix . '.destroy', $item->id) }}" method="POST" onsubmit="return confirm('Yakin hapus data ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" 
                                            class="px-3 py-1 bg-red-600 text-white rounded hover:bg-red-700 transition">
                                        Hapus
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="{{ count($columns) + 2 }}" 
                            class="px-4 py-5 text-center text-gray-500 text-sm">
                            Belum ada data.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection