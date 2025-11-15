{{-- EDIT FORM --}}
@extends('admin.adminlayout')

@section('title', 'Edit Data')

@section('content')
<div class="max-w-4xl mx-auto bg-white shadow-lg rounded-lg p-6">
    <div class="flex items-center justify-between mb-6">
        <h2 class="text-2xl font-bold text-gray-800">Edit @yield('title')</h2>
        <a href="{{ route($routePrefix . '.index') }}"
           class="inline-flex items-center px-4 py-2 bg-gray-100 text-gray-700 rounded-md hover:bg-gray-200 transition">
            ← Kembali
        </a>
    </div>

    <form action="{{ route($routePrefix . '.update', $post->id) }}" method="POST" enctype="multipart/form-data" class="space-y-4">
        @csrf
        @method('PUT')

        @foreach ($fields as $name => $type)
            <div>
                <label for="{{ $name }}" class="block text-sm font-medium text-gray-700 mb-1">
                    {{ ucfirst(str_replace('_', ' ', $name)) }}
                </label>

                @if ($type === 'textarea')
                    <textarea id="{{ $name }}" name="{{ $name }}" rows="4"
                        class="w-full border border-gray-300 rounded-md px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500">{{ old($name, $post->$name) }}</textarea>
                @elseif ($type === 'file')
                    <input type="file" id="{{ $name }}" name="{{ $name }}"
                        class="w-full border border-gray-300 rounded-md px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500" />
                    
                    @if($post->$name)
                        <div class="mt-2">
                            <p class="text-sm text-gray-500 mb-1">File saat ini:</p>
                            <img src="{{ asset('storage/' . $post->$name) }}" alt="Thumbnail" class="h-20 rounded border">
                        </div>
                    @endif
                @elseif ($type === 'select' && $name === 'kategori_id')
                    <select id="{{ $name }}" name="{{ $name }}"
                        class="w-full border border-gray-300 rounded-md px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                        <option value="">-- Pilih Kategori --</option>
                        @foreach ($kategori as $kat)
                            <option value="{{ $kat->id }}" {{ old($name, $post->kategori_id) == $kat->id ? 'selected' : '' }}>
                                {{ $kat->judul }}
                            </option>
                        @endforeach
                    </select>
                @elseif ($type === 'select' && $name === 'status')
                    <select id="{{ $name }}" name="{{ $name }}"
                        class="w-full border border-gray-300 rounded-md px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                        <option value="draft" {{ old('status', $post->status) === 'draft' ? 'selected' : '' }}>Draft</option>
                        <option value="publish" {{ old('status', $post->status) === 'publish' ? 'selected' : '' }}>Publish</option>
                    </select>
                @else
                    <input type="{{ $type }}" id="{{ $name }}" name="{{ $name }}"
                        value="{{ old($name, $post->$name) }}"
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
                Update
            </button>
        </div>
    </form>
</div>
@endsection