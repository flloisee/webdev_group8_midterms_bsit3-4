@extends('common.blog.main')

@use('App\Enums\BlogCategory')

@section('content')

        <div class="container-xl d-flex flex-wrap justify-content-between gap-2 py-3 small">
            <h1 class="fw-bolder">Blogs</h1>
            <a href="{{route('blog.create')}}" class="btn btn-dark justify-end col-md-2 d-inline-flex align-items-center justify-content-center" >New Blog</a>
        </div>
        <form action="{{route('blog')}}" method="GET">
            <div class="d-flex align-items-center gap-1 w-100 mb-1">
                <input type="text" class="flex-grow-1 min-w-0 border max-w-50 form-control" id="searchFilter" placeholder="Search title" name="q" value="{{request('q')}}">
                <select class="border form-select" name="author">
                    <option value="">All authors</option>
                    @forelse ($authors as $author)
                        <option value="{{$author->id}}"  @selected(request('author') == $author->id)>{{$author->name}}</option>
                    @empty

                    @endforelse
                </select>
                <select class="border form-select" name="category">
                    <option selected value="">All categories</option>
                        @foreach (BlogCategory::cases() as $case)
                            <option value="{{$case->value}}" @selected(request('category') == $case->value)>{{$case->label()}}</option>                        
                        @endforeach
                </select>
                <button class="btn btn-dark" type="submit">filter</button>
            </div>
        </form>

        <div class="row">
            @forelse ($blogs as $blog)
                <div class="col-4 col-md-4 col-lg-4 my-2 ">
                    <div class="card blog-card">
                        <x-blog-card
                        :category="ucfirst($blog->category?->label() ?? '')"
                        :title="$blog->title"
                        :description="$blog->description"
                        :author="$blog->blog_user?->name ?? 'Unknown author'"
                        :date="$blog->date ? \Carbon\Carbon::parse($blog->date)->format('M j') : null"
                        :url="route('blog.view', ['id'=>$blog->id])"
                        :edit-url="route('blog.edit', ['id'=>$blog->id])"
                        :delete-url="route('blog', ['id'=>$blog->id])"
                    />
                    </div>
                </div>
            @empty
                <div>No blogs found</div>
            @endforelse
        </div>
        
        <div class="mt-auto align-items-center d-flex gap-3 pt-4">
            @if ($blogs->lastPage() > 1)
                <nav>
                    <ul class="pagination">
                        <li class="page-item {{ $blogs->onFirstPage() ? 'disabled' : '' }}">
                            <a class="btn" href="{{ $blogs->previousPageUrl() ?? '#' }}"><i class="bi bi-caret-left"></i></a>
                        </li>

                        @foreach ($blogs->getUrlRange(1, $blogs->lastPage()) as $page => $url)
                            <li class="page-item {{ $page === $blogs->currentPage() ? 'active' : '' }}">
                                @if ($blogs->currentPage() == $page)
                                    <a class="btn btn-dark mx-1" href="{{ $url }}">{{ $page }}</a>
                                @else
                                    <a class="btn mx-1" href="{{ $url }}">{{ $page }}</a>
                                @endif
                            </li>
                        @endforeach

                        <li class="page-item {{ $blogs->hasMorePages() ? '' : 'disabled' }}">
                            <a class="btn" href="{{ $blogs->nextPageUrl() ?? '#' }}"><i class="bi bi-caret-right"></i></a>
                        </li>
                    </ul>
                </nav>
            @endif
        </div>
        

@endsection