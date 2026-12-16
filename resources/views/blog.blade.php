@extends('common.main')

@section('title', 'Blogs — MyBlog')

@section('content')
@php
    $filters = $filters ?? [];
    $q = $q ?? ($filters['q'] ?? request('q'));
    $author = $author ?? ($filters['author'] ?? request('author'));
    $category_id = $category_id ?? ($filters['category_id'] ?? request('category_id'));
    $tag_id = $tag_id ?? ($filters['tag_id'] ?? request('tag_id'));
    $authors = $authors ?? collect();
    $categories = $categories ?? collect();
@endphp

<div class="d-flex justify-content-between align-items-center mb-3">
    <h1 class="h3 mb-0">Blogs</h1>
    <a href="/blogs/create" class="btn btn-dark">New blog</a>
</div>

<form method="GET" action="/blogs" class="row g-2 align-items-end mb-4">
    <div class="col-md-4">
        <label for="q" class="form-label">Search title</label>
        <input type="text" id="q" name="q" class="form-control" value="{{ $q }}" placeholder="Search title">
    </div>
    <div class="col-md-3">
        <label for="author" class="form-label">Author</label>
        <select id="author" name="author" class="form-select">
            <option value="">All authors</option>
            @foreach ($authors as $authorOption)
                <option value="{{ $authorOption->id }}" @selected((string) $author === (string) $authorOption->id)>
                    {{ $authorOption->full_name }}
                </option>
            @endforeach
        </select>
    </div>
    <div class="col-md-3">
        <label for="category_id" class="form-label">Category</label>
        <select id="category_id" name="category_id" class="form-select">
            <option value="">All categories</option>
            @foreach ($categories as $category)
                <option value="{{ $category->id }}" @selected((string) $category_id === (string) $category->id)>
                    {{ $category->name }}
                </option>
            @endforeach
        </select>
    </div>
    @if (filled($tag_id))
        <input type="hidden" name="tag_id" value="{{ $tag_id }}">
    @endif
    <div class="col-md-2 d-flex gap-2">
        <button type="submit" class="btn btn-primary">Filter</button>
        <a href="/blogs" class="btn btn-outline-secondary">Reset</a>
    </div>
</form>

@if (filled($tag_id))
    <p class="text-muted small">Filtered by tag. <a href="/blogs">Clear tag filter</a></p>
@endif

<div class="row g-3">
    @forelse ($blogs as $blog)
        @php
            $authorModel = is_object($blog->users ?? null) ? $blog->users : (is_object($blog->author ?? null) ? $blog->author : null);
            $authorName = $authorModel->full_name ?? 'Unknown';
            $created = $blog->created ?? optional($blog->created_at)->format('F j, Y');
            $category = $blog->category ?? null;
            $categoryColor = is_object($category) ? ($category->color ?? null) : null;
        @endphp
        <div class="col-md-6 col-lg-4">
            <div class="card h-100">
                <div class="card-body d-flex flex-column">
                    @if (is_object($category) && filled($category->name ?? null))
                        @php
                            $isHex = filled($categoryColor) && str_starts_with((string) $categoryColor, '#');
                            $badgeClass = $isHex
                                ? 'badge'
                                : (filled($categoryColor) ? 'badge '.$categoryColor : 'badge text-bg-secondary');
                        @endphp
                        <div class="mb-2">
                            <span class="{{ $badgeClass }}" @if ($isHex) style="background-color: {{ $categoryColor }}; color: #fff;" @endif>
                                {{ $category->name }}
                            </span>
                        </div>
                    @endif

                    <h2 class="h5">
                        <a href="/blogs/{{ $blog->id }}" class="text-decoration-none">{{ $blog->title }}</a>
                    </h2>
                    <p class="text-muted flex-grow-1">{{ \Illuminate\Support\Str::limit($blog->description, 90) }}</p>
                    <p class="small mb-3">{{ $authorName }} · {{ $created }}</p>
                    <div class="d-flex gap-2">
                        <a href="/blogs/{{ $blog->id }}/edit" class="btn btn-sm btn-outline-primary">Edit</a>
                        <button type="button" class="btn btn-sm btn-outline-danger" data-bs-toggle="modal" data-bs-target="#deleteBlog{{ $blog->id }}">
                            Delete
                        </button>
                    </div>
                </div>
            </div>
            <x-confirm-delete-modal
                :id="'deleteBlog'.$blog->id"
                :action="url('/blogs/'.$blog->id)"
                title="Delete this blog?"
                message="Are you sure you want to delete this blog? It will be moved to Trash and can still be restored later."
                confirm="Delete"
            />
        </div>
    @empty
        <div class="col-12">
            <p class="text-muted mb-0">No blog found</p>
        </div>
    @endforelse
</div>

@if (method_exists($blogs, 'links'))
    <div class="d-flex justify-content-center mt-4">
        {{ $blogs->appends(request()->query())->links('pagination::bootstrap-5') }}
    </div>
@endif
@endsection
