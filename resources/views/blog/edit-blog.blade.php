@extends('common.blog.main')

@use('App\Enums\BlogCategory')

@section('content')

    @php
        $tags = array_values(array_filter(array_map('trim', explode(',', (string) $blog->tag))));
    @endphp

    <div>
        <h1 class="h3 fw-bolder mb-4">Edit blog</h1>

        <form method="POST" action="{{route('blog.update', ['id' => $blog->id])}}">
            @CSRF
            <div class="row g-3">
                <div class="col-md-6">
                    <label for="authorState" class="form-label">Author</label>
                    <select id="authorState" class="form-select" name="blogUser">
                        <option selected value="" >Pick an author</option>
                        @foreach ($blogUsers as $user)
                            <option value={{$user->id}} @selected($blog?->user_id == $user->id)>{{$user->name}}</option>
                        @endforeach
                    </select>
                </div>

                <div class="col-md-6">
                    <label for="categoryState" class="form-label">Category</label>
                    <select id="categoryState" class="form-select" name="blogCategory">
                        <option selected value="">All categories</option>
                        @foreach (BlogCategory::cases() as $case)
                            <option value="{{$case->value}}" @selected(($blog?->category ?? '') == $case->value)>{{$case?->label() ?? 'General'}}</option>                        
                        @endforeach
                    </select>
                </div>

                <div class="col-12">
                    <label for="inputTitle" class="form-label">Title</label>
                    <input type="text" id="inputTitle" class="form-control" name="blogTitle" value="{{$blog->title}}">
                </div>

                <div class="col-12">
                    <label for="inputDescription" class="form-label">Description</label>
                    <input type="text" id="inputDescription" class="form-control" name="blogDesc" value="{{$blog->description}}">
                </div>

                <div class="col-12">
                    <label class="form-label mb-2">Tags</label>
                    <div class="d-flex flex-wrap align-items-center gap-3">
                        <div class="form-check mb-0">
                            <input class="form-check-input" type="checkbox" name="blogTags[]" value="eloquent" id="tagEloquent" @checked(in_array('eloquent', $tags))>
                            <label class="form-check-label" for="tagEloquent">#Eloquent</label>
                        </div>
                        <div class="form-check mb-0">
                            <input class="form-check-input" type="checkbox" name="blogTags[]" value="beginner" id="tagBeginner" @checked(in_array('beginner', $tags))>
                            <label class="form-check-label" for="tagBeginner">#beginner</label>
                        </div>
                        <div class="form-check mb-0">
                            <input class="form-check-input" type="checkbox" name="blogTags[]" value="tips" id="tagTips" @checked(in_array('tips', $tags))>
                            <label class="form-check-label" for="tagTips">#tips</label>
                        </div>
                        <div class="form-check mb-0">
                            <input class="form-check-input" type="checkbox" name="blogTags[]" value="database" id="tagDatabase" @checked(in_array('database', $tags))>
                            <label class="form-check-label" for="tagDatabase">#database</label>
                        </div>
                    </div>
                </div>

                <div class="col-12">
    <label for="bodyEditor" class="form-label">Body</label>
    <div class="border rounded-3 overflow-hidden">
        <div id="bodyToolbar">
            <span class="ql-formats">
                <button class="ql-bold" type="button"></button>
                <button class="ql-italic" type="button"></button>
                <button class="ql-strike" type="button"></button>
            </span>
            <span class="ql-formats">
                <button class="ql-link" type="button"></button>
                <button class="ql-header" value="2" type="button"></button>
            </span>
            <span class="ql-formats">
                <button class="ql-list" value="bullet" type="button"></button>
                <button class="ql-list" value="ordered" type="button"></button>
            </span>
            <span class="ql-formats">
                <button class="ql-undo" type="button"></button>
                <button class="ql-redo" type="button"></button>
            </span>
        </div>

        <div id="bodyEditor" style="min-height: 240px;"></div>

        <input type="hidden" name="blogBody" id="bodyInput" value="{{ old('blogBody', $blog->body ?? '')}}">
    </div>
</div>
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

            <button type="submit" class="btn btn-dark mt-4">Publish blog</button>
        </form>
    </div>

@endsection
