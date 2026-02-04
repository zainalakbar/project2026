<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cafe Admin</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-gray-100">

<div class="flex h-screen">
    <!-- Sidebar -->
    <div class="w-64 bg-gray-800 text-white flex flex-col">
        <div class="p-4 text-2xl font-bold bg-gray-900">
            Cafe Admin
        </div>
        <nav class="flex-1 p-2 space-y-2">
            <a href="{{ route('admin.orders.index') }}" class="block p-3 rounded hover:bg-gray-700 {{ request()->routeIs('admin.orders.*') ? 'bg-gray-700' : '' }}">
                Orders (Monitor)
            </a>
            <a href="{{ route('admin.tables.index') }}" class="block p-3 rounded hover:bg-gray-700 {{ request()->routeIs('admin.tables.*') ? 'bg-gray-700' : '' }}">
                Tables & QR
            </a>
            <a href="{{ route('admin.menus.index') }}" class="block p-3 rounded hover:bg-gray-700 {{ request()->routeIs('admin.menus.*') ? 'bg-gray-700' : '' }}">
                Menu Management
            </a>
        </nav>
        <div class="p-4 bg-gray-900 text-sm opacity-75">
            Admin Panel
        </div>
    </div>

    <!-- Main Content -->
    <div class="flex-1 overflow-auto">
        <header class="bg-white shadow p-4 flex justify-between items-center">
            <h1 class="text-xl font-semibold text-gray-800">@yield('title', 'Dashboard')</h1>
        </header>

        <main class="p-6">
            @if(session('success'))
                <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">
                    {{ session('success') }}
                </div>
            @endif

            @yield('content')
        </main>
    </div>
</div>

</body>
</html>
