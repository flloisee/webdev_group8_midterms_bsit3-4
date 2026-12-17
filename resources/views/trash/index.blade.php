
@extends('common.blog.main')

@section('content')
    <div class="container-xl py-3">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h1 class="fw-bolder">Trash</h1>
            <a href="{{ route('blog') }}" class="btn btn-outline-secondary">Back to Blogs</a>
        </div>

        @if (session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif

        <section class="mb-5">
            <h2 class="fw-bold mb-3">Deleted Users</h2>

            <div class="table-responsive">
                <table class="table align-middle">
                    <thead>
                        <tr>
                            <th>Name</th>
                            <th>Email</th>
                            <th>Deleted</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($deletedUsers as $user)
                            <tr>
                                <td>{{ $user->name }}</td>
                                <td>{{ $user->email }}</td>
                                <td>{{ $user->deleted_at?->diffForHumans() }}</td>
                                <td>
                                    <div class="d-flex gap-2">
                                        <form action="{{ route('user.restore', $user->id) }}" method="POST">
                                            @csrf
                                            @method('PATCH')
                                            <button type="submit" class="btn btn-sm btn-outline-primary">
                                                Restore
                                            </button>
                                        </form>

                                        <button type="button" class="btn btn-sm btn-danger"
                                            data-bs-toggle="modal"
                                            data-bs-target="#deleteConfirmationModal"
                                            data-action="{{ route('user.forceDelete', $user->id) }}"
                                            data-title="Delete user forever?"
                                            data-message="This will permanently delete this user and all their associated blogs. This action cannot be undone."
                                            data-button="Delete forever">
                                            Delete forever
                                        </button>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="text-center text-secondary py-4">
                                    No deleted users.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </section>

        <section>
            <h2 class="fw-bold mb-3">Deleted Blogs</h2>

            <div class="table-responsive">
                <table class="table align-middle">
                    <thead>
                        <tr>
                            <th>Title</th>
                            <th>Author</th>
                            <th>Deleted</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($deletedBlogs as $blog)
                            <tr>
                                <td>{{ $blog->title }}</td>
                                <td>{{ $blog->blog_user?->name ?? 'Unknown author' }}</td>
                                <td>{{ $blog->deleted_at?->diffForHumans() }}</td>
                                <td>
                                    <div class="d-flex gap-2">
                                        <form action="{{ route('blog.restore', $blog->id) }}" method="POST">
                                            @csrf
                                            @method('PATCH')
                                            <button type="submit" class="btn btn-sm btn-outline-primary">
                                                Restore
                                            </button>
                                        </form>

                                        <button type="button" class="btn btn-sm btn-danger"
                                            data-bs-toggle="modal"
                                            data-bs-target="#deleteConfirmationModal"
                                            data-action="{{ route('blog.forceDelete', $blog->id) }}"
                                            data-title="Delete blog forever?"
                                            data-message="This blog will be permanently deleted. This action cannot be undone."
                                            data-button="Delete forever">
                                            Delete forever
                                        </button>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="text-center text-secondary py-4">
                                    No deleted blogs.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </section>
    </div>
@endsection
