<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>@yield('title', 'Dashboard') - POS System</title>
    <link rel="icon" type="image/svg+xml"
        href="data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 24 24' fill='%23DC2626'%3E%3Cpath d='M12 2a9 9 0 00-9 9v7c0 1.66 1.34 3 3 3h1l2-2 2 2 2-2 2 2h1c1.66 0 3-1.34 3-3v-7a9 9 0 00-9-9zM8 10a2 2 0 110-4 2 2 0 010 4zm8 0a2 2 0 110-4 2 2 0 010 4z'/%3E%3C/svg%3E">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="antialiased">
    <div class="flex min-h-screen">
        @include('layout.part.sidebar')

        <div class="flex-1 ml-64">
            @include('layout.part.topbar')

            <main class="p-6">
                @yield('content')
            </main>
        </div>
    </div>
</body>

</html>