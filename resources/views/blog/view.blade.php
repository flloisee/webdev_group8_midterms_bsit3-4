@extends('common.blog.main')

@section('content')
    <div class="flex-grow-1">
        <h1 class="fw-bolder my-2">{{$blog->title}}</h1>
        <span>
            <label class="text-secondary">{{$blog->blog_user?->name ?? 'Unknown author'}}</label>
            <label class="category px-2 align-items-center">{{$blog->category?->label() ?? ''}}</label>
            @if ($blog->tag)
                @foreach (explode(',', $blog->tag) as $tag)
                    <label class="tags px-2">#{{ trim($tag) }}</label>
                @endforeach
            @endif
            <label class="text-secondary">{{$blog->date ? \Carbon\Carbon::parse($blog->date)->format('M j') : null}}</label>
        </span>
        <div class="ql-editor p-0 mt-3">{!! $blog->body !!}</div>
    </div>
    <div class="flex-grow-1">   
        <h3 class="fw-bold">Comments ({{$blog->comments->count()}})</h3>
        @forelse ($blog->comments as $comment)
            <div class="card m-1 p-1">
                <div class="p-2">
                    <div class="d-flex align-items-center gap-2">
                    <span>
                        <label style="font-size:1rem; font-weight: bold;">{{$comment->author?->name ?? 'Unknown author'}}</label>
                    </span>
                    <span>
                        · <label class="text-secondary">{{$comment->created_at->diffForHumans()}}</label>
                    </span>
                    <form method="POST", action="{{route('blog.comment.delete', [$blog->id, $comment->id])}}" class="ms-auto">
                        @CSRF
                        @method('DELETE')
                        <button type="button"
                            class="blog-card__action blog-card__action--delete border-0 bg-transparent p-0 text-danger"
                            data-bs-toggle="modal"
                            data-bs-target="#deleteConfirmationModal"
                            data-action="{{ route('blog.comment.delete', [$blog->id, $comment->id]) }}"
                            data-title="Delete comment?"
                            data-message="Are you sure you want to delete this comment?"
                            data-button="Delete">
                            Delete <!-- ts a mess bru idk hey it works tho -->
                        </button>
                    </form>
                </div>
                <p >{{$comment->message}}</p>
                </div>
            </div>
        @empty 
            <p>No comments.</p>
        @endforelse
        <form action="{{route('blog.view.comment', $blog->id)}}" method="POST">
            @csrf
            <span>
                <label>Comment as...</label>
                <select class="border mb-2" name="author" required>
                    @forelse ($authors as $author)
                        <option value="{{$author->id}}" @selected(old('author', request('author')) == $author->id)>{{$author->name}}</option>
                    @empty

                    @endforelse
                </select>
            </span>
            <textarea class="form-control mb-2 @error('message') is-invalid @enderror" name="message" required>{{ old('message') }}</textarea>
            @error('message')
                <div class="text-danger small mb-2">{{ $message }}</div>
            @enderror
            <button class="btn btn-dark" type="submit">Post Comment</button>
        </form>
    </div>
@endsection
