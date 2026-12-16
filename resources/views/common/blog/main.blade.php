<!DOCTYPE html>
<html lang="en">
<head>
    @vite(['resources/sass/app.scss', 'resources/js/app.js'])
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>

    <style>
        .btn-xs {
            height: 40px;
        }
    </style>
</head>
<body class="d-flex flex-column min-vh-100">
    @include('common.blog.header')

    <main class="my-3 container flex-grow-1 d-flex flex-column">
        @yield('content')
    </main>
</body>
</html>