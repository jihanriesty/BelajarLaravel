
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Member Area</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="bg-[#FAF7F2] text-gray-800">

    {{-- NAVIGATION YANG SUDAH ADA --}}
    @include('layouts.navigation')

    {{-- CONTENT --}}
    <main class="max-w-7xl mx-auto p-6">
        @yield('content')
    </main>

</body>
</html>
