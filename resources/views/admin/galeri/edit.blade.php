
{{-- EDIT DATA --}}
@extends('admin.adminlayout')

@section('title', 'Edit Data')

@section('content')
<div class="flex justify-between items-center mb-8">
    <h2 class="text-3xl font-bold text-gray-800">Edit @yield('title')</h2>
    <a href="{{ route($routePrefix . '.index') }}" 
       class="inline-flex items-center px-5 py-2.5 bg-gray-100 hover:bg-gray-200 text-gray-700 rounded-xl font-medium transition duration-200">
        <i class="bi bi-arrow-left mr-2"></i> Kembali
    </a>
</div>

<div class="bg-white shadow-xl rounded-2xl p-8 border border-gray-100">
    <form action="{{ route($routePrefix . '.update', $item->id) }}" method="POST" enctype="multipart/form-data" class="space-y-6">
        @csrf
        @method('PUT')
        
        @foreach ($fields as $name => $type)
            <div class="space-y-2">
                <label for="{{ $name }}" class="block text-sm font-semibold text-gray-700">
                    {{ ucfirst($name) }}
                </label>
                
                @if ($type == 'textarea')
                    <textarea name="{{ $name }}" id="{{ $name }}" 
                        class="w-full border-2 border-gray-200 rounded-xl px-4 py-3 focus:outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-200 transition duration-200"
                        rows="5">{{ old($name, $item->$name) }}</textarea>
                @elseif ($type == 'file')
                    <input type="file" name="{{ $name }}" id="{{ $name }}" 
                        class="w-full border-2 border-gray-200 rounded-xl px-4 py-3 bg-white focus:outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-200 transition duration-200">
                    @if($item->$name)
                        <p class="text-sm text-blue-600 font-medium mt-2">
                            <i class="bi bi-file-earmark mr-1"></i>
                            File saat ini: {{ $item->$name }}
                        </p>
                    @endif
                @else
                    <input type="{{ $type }}" name="{{ $name }}" id="{{ $name }}" 
                        value="{{ old($name, $item->$name) }}"
                        class="w-full border-2 border-gray-200 rounded-xl px-4 py-3 focus:outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-200 transition duration-200">
                @endif
                
                @error($name)
                    <p class="text-red-500 text-sm font-medium mt-1">
                        {{ $message }}
                    </p>
                @enderror
            </div>
        @endforeach

        <div class="pt-6">
            <button type="submit" 
                class="inline-flex items-center px-6 py-3 bg-blue-600 hover:bg-blue-700 text-white font-semibold rounded-xl shadow hover:shadow-md transition duration-200">
                <i class="bi bi-save mr-2"></i> Update Data
            </button>
        </div>
    </form>
</div>
@endsection