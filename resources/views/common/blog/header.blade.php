<!DOCTYPE html>
<html lang="en">
<head>
    @vite(['resources/sass/app.scss', 'resources/js/app.js', 'resources/css/custom.css'])
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <nav class="navbar navbar-expand-lg bg-body-tertiary">
    <div class="container">
        <a class="navbar-brand h1 mb-0">MyBlog</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
        <span class="navbar-toggler-icon"></span>
        </button>
        <div>
            <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav justify-content-center">
                <li class="nav-item">
                <a class="nav-link {{
                    Route::is('blogsUserList') ? 'active text-primary' : '';
                }}" aria-current="page" href="{{route('blogsUserList')}}">Users</a>
                </li>
                <li class="nav-item">
                <a class="nav-link {{
                    Route::is('blogs') ? 'active text-primary' : '';
                }}" aria-current="page" href="{{route('blogs')}}">Blogs</a>
                </li>
                <li class="nav-item">
                <a class="nav-link {{
                    Route::is('blogsCreate') ? 'active text-primary' : '';
                }}" aria-current="page" href="{{route('blogsCreate')}}">New Blog</a>
                </li>
            </ul>
            </div>
        </div>
    </div>
</nav>
<hr>
</body>
</html>