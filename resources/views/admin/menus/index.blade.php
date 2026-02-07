@extends('layouts.admin')

@section('title', 'Menu Management')

@section('content')
<div class="mb-4">
    <a href="{{ route('admin.menus.create') }}" class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">Add New Menu</a>
</div>

<div class="bg-white rounded shadow overflow-x-auto">
    <table class="w-full text-left border-collapse min-w-[600px]">
        <thead class="bg-gray-100">
            <tr>
                <th class="p-3 border-b">Image</th>
                <th class="p-3 border-b">Name</th>
                <th class="p-3 border-b">Category</th>
                <th class="p-3 border-b">Price</th>
                <th class="p-3 border-b">Stock</th>
                <th class="p-3 border-b">Actions</th>
            </tr>
        </thead>
        <tbody>
            @foreach($menus as $menu)
            <tr class="hover:bg-gray-50">
                <td class="p-3 border-b">
                    @if($menu->image)
                        <img src="{{ asset('storage/' . $menu->image) }}" alt="{{ $menu->name }}" class="w-12 h-12 object-cover rounded">
                    @else
                        <span class="text-gray-400">No Img</span>
                    @endif
                </td>
                <td class="p-3 border-b font-semibold">{{ $menu->name }}</td>
                <td class="p-3 border-b">{{ $menu->category->name ?? '-' }}</td>
                <td class="p-3 border-b">Rp {{ number_format($menu->price) }}</td>
                <td class="p-3 border-b">{{ $menu->stock }}</td>
                <td class="p-3 border-b">
                    <a href="{{ route('admin.menus.edit', $menu->id) }}" class="text-blue-600 hover:underline mr-2">Edit</a>
                    <form action="{{ route('admin.menus.destroy', $menu->id) }}" method="POST" class="inline" onsubmit="return confirm('Delete this menu?');">
                        @csrf
                        @method('DELETE')
                        <button class="text-red-600 hover:underline">Delete</button>
                    </form>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection
