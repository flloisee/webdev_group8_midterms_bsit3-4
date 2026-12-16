@props([
    'category'      => 'General',
    'title'         => 'Untitled',
    'description'   => null,
    'author'        => 'Unknown author',
    'date'          => null,
    'url'           => null,
    'editUrl'       => null,
    'deleteUrl'     => null,
])

<article {{ $attributes->merge(['class' => 'blog-card card border-0 shadow-sm h-100']) }}>
    <div class="card-body d-flex flex-column p-4">
        <span class="align-self-start mb-1 blog-category">{{ $category }}</span>

        <h2 class="h6 fw-bold mb-1">
            @if ($url)
                <a href="{{ $url }}" class="text-reset text-decoration-none" style="font-size: 1.2rem">{{ $title }}</a>
            @else
                <p class="text-reset text-decoration-none" style="font-size: 1.2rem"> {{ $title }} </p>
            @endif
        </h2>
        <p class="text-secondary small mb-0 blog-card__desc">{{ substr($description, 0, 90) }}</p>

        <div class="mt-auto">
            <hr class="my-2">
            <div class="d-flex justify-content-between align-items-center">
                <p class="text-secondary small mb-0">
                    {{ $author }}@if ($date)<span class="mx-1">&middot;</span>{{ $date }}@endif
                </p>
                <div class="d-flex gap-3">
                    @if ($editUrl)
                        <a href="{{ $editUrl }}" class="blog-card__action blog-card__action--edit">Edit</a>
                    @endif
                    <a href="{{ $deleteUrl }}" class="blog-card__action blog-card__action--delete">Delete</a>
                </div>
            </div>
        </div>
    </div>
</article>