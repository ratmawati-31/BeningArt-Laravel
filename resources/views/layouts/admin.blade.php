<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>@yield('title') | Bening'Art Admin</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">

    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css','resources/js/app.js'])

</head>

<body class="bg-slate-100 font-[Poppins]">

<div class="flex min-h-screen">

    @include('layouts.partials.sidebar')

    <div class="flex-1 flex flex-col">

        @include('layouts.partials.navbar')

        <main class="flex-1 p-8 overflow-x-hidden">

            @yield('content')

        </main>

    </div>

</div>

@stack('scripts')

</body>

</html>