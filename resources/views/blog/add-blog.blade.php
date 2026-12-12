@extends('common.blog.main')

@section('content')

    <div>
        <h1 class="fw-bolder">Create blog</h1>

        <form class="row" method="POST" action="{{route('blogsCreate')}}">
            @CSRF
            <div class="">
                <label for="inputState" class="form-label">Author</label>
                <select id="inputState" class="form-select" name="blogUser">
                <option selected value="0">Pumili ng author...</option>
                @foreach ($blogUsers as $users) 
                    <option value="{{$users->id}}">{{$users->name}}</option>
                @endforeach
                </select>
            </div>
            <div class="">
                <label for="inputEmail4" class="form-label">Title</label>
                <input type="text" class="form-control" name="blogTitle">
            </div>
            <div class="">
                <label for="inputPassword4" class="form-label">Description</label>
                <input type="text" class="form-control" name="blogDesc">
            </div>
            <div class="">
                <label for="inputAddress" class="form-label">Body</label>
                <input type="text" class="form-control" placeholder="" name="blogBody">
            </div>

            <div>
                @if ($success_status == "failed") 
                    <div class="row mt-3">
                        <div class="p-3 text-danger-emphasis bg-danger-subtle rounded-3 mb-3">
                            Blog failed to post.
                        </div>
                    </div>  
                @elseif ($success_status == "success")
                    <div class="row mt-3">
                        <div class="p-3 text-success-emphasis bg-success-subtle rounded-3 mb-3">
                            Blog successfully posted.
                        </div>
                    </div>  
                @endif
            </div>

            <div class="col-12 mt-2">
                <button type="submit" class="btn btn-dark">Publish blog</button>
            </div>
        </form>
    </div>

@endsection