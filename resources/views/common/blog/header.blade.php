
<nav class="navbar navbar-expand-lg bg-body-tertiary">
    <div class="container">
        <a class="navbar-brand h1 mb-0" href="{{ route('blog') }}">MyBlog</a>

        <button class="navbar-toggler" type="button" data-bs-toggle="collapse"
            data-bs-target="#navbarNav" aria-controls="navbarNav"
            aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav justify-content-center">
                <li class="nav-item">
                    <a class="nav-link {{ Route::is('blogsUserList') ? 'active text-primary' : '' }}"
                        href="{{ route('blogsUserList') }}">Users</a>
                </li>

                <li class="nav-item">
                    <a class="nav-link {{ Route::is('blog') || Route::is('blog.view') ? 'active text-primary' : '' }}"
                        href="{{ route('blog') }}">Blogs</a>
                </li>

                <li class="nav-item">
                    <a class="nav-link {{ Route::is('blog.create') ? 'active text-primary' : '' }}"
                        href="{{ route('blog.create') }}">New Blog</a>
                </li>

                <li class="nav-item">
                    <a class="nav-link {{ Route::is('trash.*') ? 'active text-primary' : '' }}"
                        href="{{ route('trash.index') }}">Trash</a>
                </li>
            </ul>
        </div>
    </div>
</nav>
