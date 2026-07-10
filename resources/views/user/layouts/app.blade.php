<!DOCTYPE html>
<html lang="id">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>@yield('title') | Bening'Art</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">

    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">


    @vite(['resources/css/app.css','resources/js/app.js'])

    </head>

    <body class="bg-slate-50 text-slate-800" style="font-family:'Poppins',sans-serif;">

    @include('user.partials.navbar')

    <main>

        @yield('content')

    </main>

    @include('user.partials.footer')

</body>

</html>