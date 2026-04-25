<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title ?? 'Admin Dashboard' }} - Wulita Handmade</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-gray-50 text-gray-800 font-sans antialiased flex h-screen overflow-hidden">

    <x-admin-sidebar />

    <div class="flex-1 flex flex-col h-screen overflow-y-auto">
        
        <header class="bg-white shadow-sm border-b border-gray-100 px-8 py-5 flex justify-between items-center sticky top-0 z-40">
            <h2 class="text-2xl font-bold text-gray-800">{{ $header ?? 'Dashboard' }}</h2>
            
            <div class="flex items-center gap-4">
                <span class="text-sm text-gray-500">{{ now()->translatedFormat('l, d F Y') }}</span>
            </div>
        </header>

        <main class="flex-1 p-8">
            {{ $slot }}
        </main>
        
    </div>

</body>
</html>