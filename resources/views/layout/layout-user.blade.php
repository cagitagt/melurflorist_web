<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Melur | Florist</title>
    @vite('resources/css/app.css')
</head>
<body class="flex flex-col justify-between w-full min-h-screen bg-rose-50">
    @include('partials.header')

    <main class="container flex-grow mx-auto my-16 ">
        @yield('content')
    </main>

    @include('partials.footer')

</body>
</html>