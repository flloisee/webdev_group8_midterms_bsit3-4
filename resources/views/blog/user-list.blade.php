@extends('common.blog.main')

@section('content')
    <style>
        .btn-xs {
            height: 40px;
        }
    </style>

    <div>
        <h1 class="fw-bolder mb-5">Users</h1>
        @if ($success_status == "success")
            <div class="row">
                <div class="p-3 text-success-emphasis bg-success-subtle rounded-3 mb-3">
                    User saved.
                </div>
            </div>
        @elseif ($success_status == "failed")
            <div class="row">
                <div class="p-3 text-danger-emphasis bg-danger-subtle rounded-3 mb-3">
                    Failed to save user.
                </div>
            </div>
        @endif

        <form method="POST" action="{{route('blogsUserList')}}">
        @CSRF
            <div class="container">
                <div class="row">
                    <div class="mb-3 col-md-4">
                        <label for="floatingInput" class="form-label">Name</label>
                        <input type="text" class="form-control" id="exampleInputEmail1" aria-describedby="emailHelp" placeholder="Juan Dela Cruz" name="blogUserName">
                    </div>
                    <div class="mb-3 col-md-4">
                        <label for="exampleInputPassword1" class="form-label">Email</label>
                        <input type="email" class="form-control" id="exampleInputPassword1" placeholder="juan.delacruz@example.com" name="blogUserEmail">
                    </div>
                    <button type="submit" class="btn btn-dark col-md-4 mt-3 btn-xs align-self-center">Submit</button>
                </div>
            </div>
        </form>

        <div class="row">
            <table class="table">
                <thead>
                    <tr>
                    <th scope="col">First</th>
                    <th scope="col">Email</th>
                    <th scope="col">Blogs</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($blogUsers as $user)
                        <tr>
                        <td>{{$user->name}}</td>
                        <td>{{$user->email}}</td>
                        <td>{{$user->blog_count}} {{Str::plural('post', $user->blog_count)}}</td> <!-- turns "post" into plural form depending on the blog count idk how they do it, prolly a LUT -->
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4">No users found.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

@endsection