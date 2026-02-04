@extends('layouts.admin')

@section('title', 'Edit Menu')

@section('content')
<div class="max-w-xl mx-auto bg-white p-6 rounded shadow">
    <form action="{{ route('admin.menus.update', $menu->id) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')
        <div class="mb-4">
            <label class="block text-gray-700 mb-2">Menu Name</label>
            <input type="text" name="name" class="w-full border p-2 rounded" required value="{{ $menu->name }}">
        </div>
        
        <div class="mb-4">
            <label class="block text-gray-700 mb-2">Category</label>
            <select name="category_id" class="w-full border p-2 rounded" required>
                @foreach($categories as $category)
                    <option value="{{ $category->id }}" {{ $menu->category_id == $category->id ? 'selected' : '' }}>
                        {{ $category->name }} ({{ $category->type }})
                    </option>
                @endforeach
            </select>
        </div>

        <div class="grid grid-cols-2 gap-4 mb-4">
            <div>
                <label class="block text-gray-700 mb-2">Price</label>
                <input type="number" name="price" class="w-full border p-2 rounded" required value="{{ $menu->price }}">
            </div>
            <div>
                <label class="block text-gray-700 mb-2">Stock</label>
                <input type="number" name="stock" class="w-full border p-2 rounded" required value="{{ $menu->stock }}">
            </div>
        </div>

        <div class="mb-4">
            <label class="block text-gray-700 mb-2">Image</label>
            @if($menu->image)
                <img src="{{ asset('storage/' . $menu->image) }}" class="w-20 h-20 object-cover mb-2 rounded">
            @endif
            <input type="file" name="image" class="w-full border p-2 rounded">
        </div>

        <div class="mb-4">
            <label class="block text-gray-700 mb-2">Description</label>
            <textarea name="description" class="w-full border p-2 rounded" rows="3">{{ $menu->description }}</textarea>
        </div>

        <div class="flex justify-end">
            <a href="{{ route('admin.menus.index') }}" class="text-gray-600 mr-4 py-2">Cancel</a>
            <button class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">Update Menu</button>
        </div>
    </form>
</div>
@endsection
