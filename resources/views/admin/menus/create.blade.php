@extends('layouts.admin')

@section('title', 'Add New Menu')

@section('content')
<div class="max-w-xl mx-auto bg-white p-6 rounded shadow">
    <form action="{{ route('admin.menus.store') }}" method="POST" enctype="multipart/form-data">
        @csrf
        <div class="mb-4">
            <label class="block text-gray-700 mb-2">Menu Name</label>
            <input type="text" name="name" class="w-full border p-2 rounded" required>
        </div>
        
        <div class="mb-4">
            <label class="block text-gray-700 mb-2">Category</label>
            <select name="category_id" class="w-full border p-2 rounded" required>
                <option value="">Select Category</option>
                @foreach($categories as $category)
                    <option value="{{ $category->id }}">{{ $category->name }} ({{ $category->type }})</option>
                @endforeach
            </select>
        </div>

        <div class="grid grid-cols-2 gap-4 mb-4">
            <div>
                <label class="block text-gray-700 mb-2 font-bold">Regular Price (Food/Snack)</label>
                <input type="number" name="price" class="w-full border p-2 rounded" placeholder="Enter price for food">
            </div>
            
            <div class="col-span-2 bg-blue-50 p-4 rounded border border-blue-200">
                <h4 class="font-bold text-blue-800 mb-3">Drink Variants (Optional)</h4>
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-gray-700 mb-2">HOT Price (Rp)</label>
                        <input type="number" name="price_hot" class="w-full border p-2 rounded" placeholder="e.g. 15000">
                    </div>
                    <div>
                        <label class="block text-gray-700 mb-2">ICE Price (Rp)</label>
                        <input type="number" name="price_ice" class="w-full border p-2 rounded" placeholder="e.g. 17000">
                    </div>
                </div>
            </div>
            <div>
                <label class="block text-gray-700 mb-2">Stock</label>
                <input type="number" name="stock" class="w-full border p-2 rounded" required value="100">
            </div>
        </div>

        <div class="mb-4">
            <label class="block text-gray-700 mb-2">Image</label>
            <input type="file" name="image" class="w-full border p-2 rounded">
        </div>

        <div class="mb-4">
            <label class="block text-gray-700 mb-2">Description</label>
            <textarea name="description" class="w-full border p-2 rounded" rows="3"></textarea>
        </div>

        <div class="flex justify-end">
            <a href="{{ route('admin.menus.index') }}" class="text-gray-600 mr-4 py-2">Cancel</a>
            <button class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">Save Menu</button>
        </div>
    </form>
</div>
@endsection
