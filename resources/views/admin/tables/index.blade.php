@extends('layouts.admin')

@section('title', 'Table Management')

@section('content')
<div class="grid grid-cols-1 md:grid-cols-3 gap-6">
    <!-- Create Table Form -->
    <div class="bg-white p-6 rounded shadow">
        <h2 class="text-lg font-bold mb-4">Add New Table</h2>
        <form action="{{ route('admin.tables.store') }}" method="POST">
            @csrf
            <div class="mb-4">
                <label class="block text-gray-700 mb-2">Table Number / ID</label>
                <input type="text" name="table_number" class="w-full border p-2 rounded" placeholder="e.g. 01, A1" required>
            </div>
            <button class="w-full bg-blue-600 text-white py-2 rounded hover:bg-blue-700">Generate QR</button>
        </form>
    </div>

    <!-- Table List & QR Codes -->
    <div class="col-span-1 md:col-span-2 bg-white p-6 rounded shadow">
        <h2 class="text-lg font-bold mb-4">Tables List</h2>
        <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-4">
            @foreach($tables as $table)
                <div class="border rounded p-4 text-center">
                    <div class="mb-3 flex justify-center">
                        <!-- Generate QR Code pointing to the customer ordering URL -->
                        {!! SimpleSoftwareIO\QrCode\Facades\QrCode::size(100)->generate(url('/table/' . $table->table_number)) !!}
                    </div>
                    <h3 class="font-bold text-lg">Table {{ $table->table_number }}</h3>
                    <p class="text-sm text-gray-500 mb-2 {{ $table->status == 'filled' ? 'text-red-500' : 'text-green-500' }}">
                        {{ ucfirst($table->status) }}
                    </p>
                    <form action="{{ route('admin.tables.destroy', $table->id) }}" method="POST" onsubmit="return confirm('Delete this table?');">
                        @csrf
                        @method('DELETE')
                        <button class="text-xs text-red-600 hover:underline">Delete</button>
                    </form>
                    <a href="{{ url('/table/' . $table->table_number) }}" target="_blank" class="text-xs text-blue-600 hover:underline block mt-1">Visit Link</a>
                </div>
            @endforeach
        </div>
    </div>
</div>
@endsection
