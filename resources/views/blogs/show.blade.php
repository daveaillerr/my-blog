@extends('common.main')

@section('title', ($blog->title ?? 'Blog').' — MyBlog')

@section('content')
@php
    $authorModel = is_object($blog->users ?? null) ? $blog->users : (is_object($blog->author ?? null) ? $blog->author : null);
    $authorName = $authorModel->full_name ?? 'Unknown';
    $created = $blog->created ?? optional($blog->created_at)->format('F j, Y');
    $comments = collect($blog->comments ?? [])->sortByDesc(function ($comment) {
        return $comment->created_at ?? $comment->id ?? 0;
    });
    $users = $users ?? collect();
@endphp

<article class="mb-5">
    <h1 class="h2 mb-2">{{ $blog->title }}</h1>
    <p class="text-muted">
        {{ $authorName }}
        @if (is_object($blog->category ?? null) && filled($blog->category->name ?? null))
            · {{ $blog->category->name }}
        @endif
        · {{ $created }}
    </p>

    @if (isset($blog->tags) && count($blog->tags))
        <div class="mb-3 d-flex flex-wrap gap-2">
            @foreach ($blog->tags as $tag)
                <a href="{{ url('/blogs?tag_id='.$tag->id) }}" class="badge text-bg-light text-decoration-none border">{{ $tag->name }}</a>
            @endforeach
        </div>
    @endif

    <div class="blog-body">
        {!! $blog->safe_body !!}
    </div>
</article>

<section>
    <h2 class="h4 mb-3">Comments ({{ $comments->count() }})</h2>

    @forelse ($comments as $comment)
        <div class="border-bottom py-3">
            <div class="d-flex justify-content-between align-items-start gap-2">
                <div>
                    <strong>{{ $comment->user?->full_name ?? 'Unknown' }}</strong>
                    <span class="text-muted small">
                        · {{ optional($comment->created_at)->diffForHumans() ?? '' }}
                    </span>
                    <p class="mb-0 mt-1">{{ $comment->body }}</p>
                </div>
                <button type="button" class="btn btn-sm btn-outline-danger" data-bs-toggle="modal" data-bs-target="#deleteComment{{ $comment->id }}">
                    Delete
                </button>
            </div>
            <x-confirm-delete-modal
                :id="'deleteComment'.$comment->id"
                :action="url('/comments/'.$comment->id)"
                title="Delete this comment?"
                message="Are you sure you want to delete this comment? This cannot be undone and it cannot be restored from Trash."
                confirm="Delete"
            />
        </div>
    @empty
        <p class="text-muted">No comments yet.</p>
    @endforelse

    <form method="POST" action="{{ url('/blogs/'.$blog->id.'/comments') }}" class="mt-4">
        @csrf
        <div class="mb-3">
            <label for="user_id" class="form-label">Comment as</label>
            <select
                id="user_id"
                name="user_id"
                class="form-select @error('user_id') is-invalid @enderror"
                required
            >
                <option value="">Select user</option>
                @foreach ($users as $user)
                    <option value="{{ $user->id }}" @selected((string) old('user_id') === (string) $user->id)>
                        {{ $user->full_name }}
                    </option>
                @endforeach
            </select>
            @error('user_id')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>
        <div class="mb-3">
            <label for="comment_body" class="form-label">Comment</label>
            <textarea
                id="comment_body"
                name="body"
                rows="4"
                maxlength="1000"
                class="form-control @error('body') is-invalid @enderror"
                required
            >{{ old('body') }}</textarea>
            @error('body')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>
        <button type="submit" class="btn btn-dark">Post comment</button>
    </form>
</section>
@endsection
