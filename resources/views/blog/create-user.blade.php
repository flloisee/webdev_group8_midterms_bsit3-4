@extends('common.blog.main')

@section('content')

    <!-- @dump(session()->all()) -->

    <div class="row">
        <h1 class="fw-bolder mb-5 col-11">Create User</h1>
        <form method="POST" action="{{ route('blogsCreateUser') }}">
            @CSRF
            <div class="mb-3 col-6">
                <label for="exampleInputEmail1" class="form-label">Name</label>
                <input type="text" class="form-control" id="exampleInputEmail1" aria-describedby="emailHelp" name="name" value="{{old('name')}}">
            </div>
            <div class="mb-3 col-6">
                <label for="exampleInputPassword1" class="form-label">Email</label>
                <input type="email" class="form-control" id="exampleInputEmail1" aria-describedby="emailHelp" name="email" value="{{old('email')}}">
                @if ($errors->any())
                    @foreach($errors->all() as $error)
                        <p class="text-danger">{{ $error }}</p>
                    @endforeach
                @endif
            </div>
            <label for="exampleInputEmail1" class="form-label">Status</label>
            <div class="col-6">
                <div class="input-group mb-3">
                    <select class="form-select" id="inputGroupSelect01" name="status">
                        <option value="" @selected(is_null(old('status')))>No Status</option>
                        @foreach ($statuses as $status)
                            <option value="{{ $status->id }}" @selected(old('status') == $status->id)>
                                {{ $status->status }}
                            </option>
                        @endforeach
                    </select>
                </div>
            </div>
            <button type="submit" class="btn btn-dark col-1">Submit</button>
            <a href="{{ route('blogsUserList') }}" class="col-1 btn btn-xs text-secondary">Cancel</a>
        </form>
    </div>

@endsection