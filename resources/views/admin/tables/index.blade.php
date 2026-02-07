@extends('layouts.admin')

@section('title', 'Manajemen Meja')

@section('content')
<div class="grid grid-cols-1 md:grid-cols-3 gap-6">
    <!-- Create Table Form -->
    <div class="bg-white p-6 rounded shadow border-t-4 border-blue-600">
        <h2 class="text-lg font-bold mb-4 flex items-center gap-2">
            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-6 h-6 text-blue-600">
                <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v6m3-3H9m12 0a9 9 0 11-18 0 9 9 0 0118 0z" />
            </svg>
            Registrasi Meja Baru
        </h2>
        <form action="{{ route('admin.tables.store') }}" method="POST">
            @csrf
            <div class="mb-4">
                <label class="block text-gray-700 mb-2 font-medium">Nomor Meja / ID</label>
                <input type="text" name="table_number" class="w-full border p-2 rounded focus:ring focus:ring-blue-200 focus:border-blue-400 outline-none transition" placeholder="Contoh: 01, A1" required>
            </div>
            <div class="mb-4">
                <label class="block text-gray-700 mb-2 font-medium">Lokasi Lantai</label>
                <select name="floor" class="w-full border p-2 rounded focus:ring focus:ring-blue-200 focus:border-blue-400 outline-none transition" required>
                    <option value="Lantai 1">Lantai 1</option>
                    <option value="Lantai 2">Lantai 2</option>
                    <option value="Lantai 3">Lantai 3</option>
                </select>
            </div>
            <button class="w-full bg-blue-600 text-white py-2 rounded hover:bg-blue-700 transition font-semibold shadow-md">
                Generate QR Code
            </button>
        </form>
    </div>

    <!-- Table List & QR Codes -->
    <div class="col-span-1 md:col-span-2 bg-white p-6 rounded shadow border-t-4 border-gray-600">
        <h2 class="text-lg font-bold mb-4 flex items-center gap-2">
            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-6 h-6 text-gray-600">
                <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6A2.25 2.25 0 016 3.75h2.25A2.25 2.25 0 0110.5 6v2.25a2.25 2.25 0 01-2.25 2.25H6a2.25 2.25 0 01-2.25-2.25V6zM3.75 15.75A2.25 2.25 0 016 13.5h2.25a2.25 2.25 0 012.25 2.25V18a2.25 2.25 0 01-2.25 2.25H6A2.25 2.25 0 013.75 18v-2.25zM13.5 6a2.25 2.25 0 012.25-2.25H18A2.25 2.25 0 0120.25 6v2.25A2.25 2.25 0 0118 10.5h-2.25a2.25 2.25 0 01-2.25-2.25V6zM13.5 15.75a2.25 2.25 0 012.25-2.25H18a2.25 2.25 0 012.25 2.25V18A2.25 2.25 0 0118 20.25h-2.25A2.25 2.25 0 0113.5 18v-2.25z" />
            </svg>
            Daftar Meja
        </h2>
        @foreach($tables->groupBy('floor') as $floor => $floorTables)
            <div class="mb-8">
                <h3 class="font-bold text-gray-800 text-lg mb-4 border-b pb-2 flex items-center gap-2">
                    <span class="bg-gray-200 text-gray-700 text-xs px-2 py-1 rounded">{{ $floor }}</span>
                </h3>
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6">
                    @foreach($floorTables as $table)
                        <div class="bg-white border border-gray-200 rounded-xl shadow-sm hover:shadow-md transition-all duration-300 relative overflow-hidden group">
                            <!-- Status Badge -->
                            <div class="absolute top-3 right-3 z-10">
                                @if($table->status == 'filled')
                                    <span class="bg-red-100 text-red-700 text-[10px] font-bold px-2 py-1 rounded-full border border-red-200 shadow-sm flex items-center gap-1">
                                        <span class="w-1.5 h-1.5 bg-red-500 rounded-full animate-pulse"></span>
                                        Terisi
                                    </span>
                                @else
                                    <span class="bg-green-100 text-green-700 text-[10px] font-bold px-2 py-1 rounded-full border border-green-200 shadow-sm flex items-center gap-1">
                                        <span class="w-1.5 h-1.5 bg-green-500 rounded-full"></span>
                                        Tersedia
                                    </span>
                                @endif
                            </div>

                            <!-- Floor Badge -->
                            <div class="absolute top-3 left-3 z-10">
                                <span class="bg-blue-50 text-blue-600 text-[10px] font-bold px-2 py-1 rounded border border-blue-100 shadow-sm">
                                    {{ $table->floor }}
                                </span>
                            </div>

                            <div class="p-5 flex flex-col h-full">
                                <!-- Header & Icon -->
                                <div class="flex flex-col items-center mb-4 mt-4">
                                    <div class="w-14 h-14 bg-gray-50 rounded-full flex items-center justify-center mb-2 text-gray-400 group-hover:text-blue-500 group-hover:bg-blue-50 transition-colors">
                                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-7 h-7">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 3.75v4.5m0-4.5h16.5m-16.5 4.5h7.5M3.75 3.75h16.5m16.5 4.5v4.5m0 4.5h-7.5m-9 0h9m-9 0v4.5m9-4.5v4.5" />
                                        </svg>
                                    </div>
                                    <h3 class="font-bold text-lg text-gray-800">Meja {{ $table->table_number }}</h3>
                                </div>

                                <!-- QR Code Area -->
                                <div class="flex-1 flex flex-col items-center justify-center py-4 bg-gray-50 rounded-lg border border-gray-100 mb-4">
                                    <div class="bg-white p-2 rounded shadow-sm max-w-full">
                                        <div class="w-24 h-24 mx-auto">
                                            {!! SimpleSoftwareIO\QrCode\Facades\QrCode::size(100)->generate(url('/table/' . $table->table_number)) !!} 
                                        </div>
                                    </div>
                                    <p class="text-[10px] text-gray-400 mt-2 italic text-center">Scan untuk pesan</p>
                                </div>

                                <!-- Link Box (Fixed Layout) -->
                                <div class="flex items-center bg-gray-900 rounded-md overflow-hidden mb-4 border border-gray-700 shadow-inner">
                                    <div class="flex-1 px-3 py-2 overflow-hidden">
                                        <p class="text-[10px] text-green-400 font-mono truncate select-all" title="{{ url('/table/' . $table->table_number) }}">
                                            {{ url('/table/' . $table->table_number) }}
                                        </p>
                                    </div>
                                    <button onclick="copyToClipboard('{{ url('/table/' . $table->table_number) }}')" 
                                            class="bg-gray-800 hover:bg-gray-700 text-gray-300 px-3 py-2 border-l border-gray-700 transition-colors flex items-center justify-center h-full"
                                            title="Salin Link">
                                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-4 h-4">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 17.25v3.375c0 .621-.504 1.125-1.125 1.125h-9.75a1.125 1.125 0 01-1.125-1.125V7.875c0-.621.504-1.125 1.125-1.125H6.75a9.06 9.06 0 011.5.124m7.5 10.376h3.375c.621 0 1.125-.504 1.125-1.125V11.25c0-6.228-5.092-11.25-11.25-11.25v3.375c0 .621.504 1.125 1.125 1.125h9.75c.621 0 1.125.504 1.125 1.125z" />
                                        </svg>
                                    </button>
                                </div>

                                <!-- Action Buttons -->
                                <div class="grid grid-cols-2 gap-3 border-t pt-4">
                                    <a href="{{ url('/table/' . $table->table_number) }}" target="_blank" 
                                       class="flex items-center justify-center gap-1.5 text-xs font-medium text-blue-600 bg-blue-50 py-2 rounded hover:bg-blue-100 transition-colors">
                                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-3.5 h-3.5">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 6H5.25A2.25 2.25 0 003 8.25v10.5A2.25 2.25 0 005.25 21h10.5A2.25 2.25 0 0018 18.75V10.5m-10.5 6L21 3m0 0h-5.25M21 3v5.25" />
                                        </svg>
                                        Pratinjau
                                    </a>
                                    
                                    <form action="{{ route('admin.tables.destroy', $table->id) }}" method="POST" onsubmit="return confirm('Hapus meja ini?');" class="w-full">
                                        @csrf
                                        @method('DELETE')
                                        <button class="w-full flex items-center justify-center gap-1.5 text-xs font-medium text-red-600 bg-red-50 py-2 rounded hover:bg-red-100 transition-colors">
                                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-3.5 h-3.5">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M14.74 9l-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 01-2.244 2.077H8.084a2.25 2.25 0 01-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 00-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 013.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 00-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916m7.5 0a48.667 48.667 0 00-7.5 0" />
                                            </svg>
                                            Hapus
                                        </button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        @endforeach
    </div>
</div>
@endsection

@section('scripts')
<script>
    function copyToClipboard(text) {
        navigator.clipboard.writeText(text).then(() => {
            // Show SweetAlert2 Toast
            const Toast = Swal.mixin({
                toast: true,
                position: 'top-end',
                showConfirmButton: false,
                timer: 2000,
                timerProgressBar: true,
                didOpen: (toast) => {
                    toast.addEventListener('mouseenter', Swal.stopTimer)
                    toast.addEventListener('mouseleave', Swal.resumeTimer)
                }
            });
            
            Toast.fire({
                icon: 'success',
                title: 'Link berhasil disalin!'
            });
        }).catch(err => {
            console.error('Failed to copy: ', err);
        });
    }
</script>
@endsection
