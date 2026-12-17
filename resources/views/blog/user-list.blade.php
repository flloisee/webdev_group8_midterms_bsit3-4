@extends('common.blog.main')

@section('content')
<!-- @dump(session()->all()) -->


    <div>
        <div class="row">
            <h1 class="fw-bolder mb-5 col-11">Users</h1>
            <button type="button" class="btn btn-dark col-1 btn-xs" onclick="window.location='{{ route('blogsCreateUser') }}'">
                Add User
            </button>
        </div>

        @if (session('status'))
            <div class="row">
                <div class="p-3 text-success-emphasis bg-success-subtle rounded-3 mb-3">
                    {{ session('status') }}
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
                            <option value="no_status" @selected(request('status_id') === 'none')>No Status</option>
                            @foreach ($statuses as $status)
                                <option value="{{ $status->id }}" @selected(request('status_id') == $status->id)>
                                    {{ $status->status }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                </div>
                    <button type="submit" class="col-1 btn btn-dark btn-xs">Filter</button>
                    <a href="{{ route('blogsUserList') }}" class="col-1 btn btn-xs text-secondary">Reset</a>
            </div>
        </form>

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
                                <a href="{{ route('blogsEditUser', $user->id) }}" class="btn text-primary ">Edit</a>
                                    <button type="button" class="btn text-danger"
                                        data-bs-toggle="modal"
                                        data-bs-target="#deleteConfirmationModal"
                                        data-action="{{ route('user.delete', $user->id) }}"
                                        data-title="Delete user?"
                                        data-message="This user will be moved to Trash. You can restore them later."
                                        data-button="Delete">
                                        Delete
                                    </button>
                                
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