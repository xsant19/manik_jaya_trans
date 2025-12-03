<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Admin | Manik Jaya Trans</title>
    @vite('resources/css/app.css')
</head>

<body class="flex bg-gray-100 min-h-screen">

    @include('admin.layouts.sidebar')

    <main class="flex-1 p-8">
        <h1 class="text-3xl font-bold mb-6">@yield('title')</h1>

        @if(session('success'))
            <div class="p-4 mb-4 bg-green-100 text-green-700 rounded">
                {{ session('success') }}
            </div>
        @endif

        @yield('content')
    </main>

</body>
</html>
