<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>POS Lite - Sistema de Punto de Venta</title>
    <script src="https://cdn.tailwindcss.com"></script>
    @livewireStyles
</head>
<body class="bg-gray-100">
    <nav class="bg-blue-600 text-white shadow-lg">
        <div class="container mx-auto px-4 py-4">
            <div class="flex items-center justify-between">
                <div class="flex items-center space-x-4">
                    <h1 class="text-2xl font-bold">💼 POS Lite</h1>
                    <span class="text-sm opacity-75">Sistema Punto de Venta</span>
                </div>
                <div class="flex space-x-4">
                    <a href="{{ route('dashboard') }}" class="hover:bg-blue-700 px-3 py-2 rounded {{ request()->routeIs('dashboard') ? 'bg-blue-700' : '' }}">📊 Dashboard</a>
                    <a href="{{ route('pos') }}" class="hover:bg-blue-700 px-3 py-2 rounded {{ request()->routeIs('pos') ? 'bg-blue-700' : '' }}">🏪 Vender</a>
                    <a href="{{ route('products') }}" class="hover:bg-blue-700 px-3 py-2 rounded {{ request()->routeIs('products') ? 'bg-blue-700' : '' }}">📦 Productos</a>
                    <a href="{{ route('stock-entry') }}" class="hover:bg-blue-700 px-3 py-2 rounded {{ request()->routeIs('stock-entry') ? 'bg-blue-700' : '' }}">📥 Entrada Stock</a>
                </div>
            </div>
        </div>
    </nav>

    <main class="container mx-auto px-4 py-6">
        {{ $slot }}
    </main>

    @livewireScripts
</body>
</html>
