@extends('common.blog.main')

@section('content')

    <div class="row">
        <h1 class="fw-bolder mb-5 col-11">Edit User</h1>
        <form class="">
            <div class="mb-3 col-6">
                <label for="exampleInputEmail1" class="form-label">Name</label>
                <input type="email" class="form-control" id="exampleInputEmail1" aria-describedby="emailHelp" name="userEditName">
            </div>
            <div class="mb-3 col-6">
                <label for="exampleInputPassword1" class="form-label">Email</label>
                <input type="email" class="form-control" id="exampleInputEmail1" aria-describedby="emailHelp" name="userEditEmail">
            </div>
            <div class="col-6">
                <div class="input-group mb-3">
                    <select class="form-select" id="inputGroupSelect01">
                        <option selected>Choose...</option>
                        <option value="1">One</option>
                        <option value="2">Two</option>
                        <option value="3">Three</option>
                    </select>
                </div>
            </div>
            <button type="submit" class="btn btn-dark col-1">Submit</button>
        </form>
    </div>

@endsection