@extends('common.blog.main')

@section('content')
    <div>
        <div class="row">
            <h1 class="fw-bolder mb-5 col-11">Users</h1>
            <button type="button" class="btn btn-dark col-1 btn-xs">
                <a href="{{ route('blogsCreateUser') }}" class="text-decoration-none text-white">Add User</a>
            </button>
        </div>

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

        <form method="GET" action="{{ route('blogsUserList') }}">
            <div class="row">
                <div class="col-8">
                    <div class="input-group flex-nowrap">
                        <span class="input-group-text" id="addon-wrapping">🔎</span>
                        <input type="text" class="form-control" placeholder="Search name or email" aria-label="Search name or email" aria-describedby="addon-wrapping" name="q" value="{{ request('q') }}">
                    </div>
                </div>
                <div class="col-2">
                    <div class="input-group mb-3">
                        <select class="form-select" id="inputGroupSelect01" name="status_id">
                            <option value="none" @selected(request('status_id') === 'none')>No Status</option>
                            @foreach ($statuses as $status)
                                <option value="{{ $status->id }}" @selected(request('status_id') == $status->id)>
                                    {{ $status->status }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                </div>
                    <button type="submit" class="col-1 btn btn-dark btn-xs">Filter</button>
                    <a href="{{ route('blogsUserList') }}" class="col-1 btn btn-xs">Reset</a>
            </div>
        </form>

       <!--  <form method="POST" action="{{route('blogsUserList')}}">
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
        </form> -->

        <div class="row">
            <table class="table">
                <thead>
                    <tr>
                    <th scope="col">First</th>
                    <th scope="col">Email</th>
                    <th scope="col">Status</th>
                    <th scope="col">Blogs</th>
                    <th></th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($blogUsers as $user)
                        <tr>
                        <td class="">{{$user->name}}</td>
                        <td>{{$user->email}}</td>
                        <td>
                            <x-status-pill :status-id="$user->status" :label="$user->statusInfo?->status"/> 
                        </td>
                        <td class="col">
                            <div class="bg-primary text-primary p-2 rounded-pill" 
                            style="
                                --bs-bg-opacity: .25;
                                width: 64px;
                            ">
                                {{$user->blog_count}} {{Str::plural('post', $user->blog_count)}}
                            </div>
                        </td> <!-- turns "post" into plural form depending on the blog count idk how they do it, prolly a LUT -->
                        <td>
                            <div class="d-flex">
                                <form method="POST" action="{{ route('blogsEditUser', $user->id) }}">
                                    @CSRF
                                    <button type="submit" class="btn text-primary">Edit</button>
                                </form>
                                <form method="POST"> <!-- Adrianne ikaw na rito pati sa flash message -->
                                    @CSRF
                                    <button type="submit" class="btn text-danger">Delete</button>
                                </form>
                            </div>
                        </td>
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