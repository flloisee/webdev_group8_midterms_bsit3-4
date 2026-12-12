@extends('common.blog.main')

@section('content')

    <div class="row">
        <h1 class="fw-bolder">Blogs</h1>
        <table class="table col-3">
            <thead>
                <tr>
                <th scope="col">Title</th>
                <th scope="col">Description</th>
                <th scope="col">Author</th>
                <th scope="col">Created</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($blogs as $blog)
                    <tr>
                        <td>{{$blog->title}}</td>
                        <td>{{$blog->description}}</td>
                        <td>{{$blog->blog_user?->name}}</td>
                        <td>{{$blog->date}}</td>
                    </tr>
                @empty
                    <tr class="col-4">
                        <td>No blog posts.</td>
                    </tr>
                @endforelse
                
            </tbody>
        </table>
    </div>

@endsection