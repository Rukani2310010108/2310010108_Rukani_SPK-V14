<!DOCTYPE html>
<html lang="id" class="h-full bg-white">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'TaskFlow Auth')</title>
    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="h-full flex items-center justify-center p-4">

    <div class="w-full max-w-md">
        <!-- Logo / Brand Global -->
        <div class="text-center mb-8">
            <div class="inline-flex items-center justify-center w-16 h-16 rounded-2xl bg-gradient-to-br from-blue-600 to-purple-600 text-white font-bold text-2xl shadow-lg shadow-blue-500/20 mb-3">
                TF
            </div>
            <h2 class="text-2xl font-bold text-gray-900 tracking-tight">@yield('brand_title', 'TaskFlow Inventory')</h2>
            <p class="text-sm text-gray-500 mt-1">@yield('brand_subtitle', 'Sistem Kontrol Min-Max & SPK SMART')</p>
        </div>

        <!-- Area Form (Yield Content) -->
        @yield('content')

    </div>

</body>
</html>