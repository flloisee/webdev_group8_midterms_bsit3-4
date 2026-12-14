<!DOCTYPE html>
<html lang="en">
<head>
    @vite(['resources/sass/app.scss', 'resources/js/app.js', 'resources/css/custom.css'])
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>

    <style>
        .btn-xs {
            height: 40px;
        }
    </style>
</head>
<body>
    @include('common.blog.header')

    <div class="my-3 container">
        @yield('content')
    </div>
</body>
</html>