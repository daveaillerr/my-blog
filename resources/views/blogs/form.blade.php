@php
    $blog = $blog ?? null;
    $isEdit = filled(data_get($blog, 'id'));
    $users = $users ?? collect();
    $categories = $categories ?? collect();
    $tags = $tags ?? collect();
    $action = $isEdit ? '/blogs/'.$blog->id : '/blogs';

    $selected = old('tags');
    if ($selected === null) {
        if (isset($selectedTagIds)) {
            $selected = $selectedTagIds;
        } elseif (isset($selectedTags)) {
            $selected = $selectedTags;
        } elseif (is_object($blog) && method_exists($blog, 'relationLoaded') && $blog->relationLoaded('tags')) {
            $selected = $blog->tags->pluck('id')->all();
        } elseif (is_object($blog) && isset($blog->tags)) {
            $selected = collect($blog->tags)->pluck('id')->filter()->all() ?: collect($blog->tags)->all();
        } else {
            $selected = [];
        }
    }
    $selected = collect($selected)->map(fn ($id) => (int) $id);

    $authorValue = old('author', is_numeric($blog?->author) ? $blog->author : ($blog?->user_id ?? ''));
    $bodyValue = old('body', $blog?->safe_body ?? $blog?->body ?? '');
@endphp

<div class="d-flex justify-content-between align-items-center mb-3">
    <h1 class="h3 mb-0">{{ $isEdit ? 'Edit blog' : 'New blog' }}</h1>
</div>

<form method="POST" action="{{ $action }}" id="blog-form">
    @csrf
    @if ($isEdit)
        @method('PUT')
    @endif

    <div class="mb-3">
        <label for="author" class="form-label">Author</label>
        <select
            id="author"
            name="author"
            class="form-select @error('author') is-invalid @enderror"
            required
        >
            <option value="">Select author</option>
            @foreach ($users as $user)
                <option value="{{ $user->id }}" @selected((string) $authorValue === (string) $user->id)>
                    {{ $user->full_name }}
                </option>
            @endforeach
        </select>
        @error('author')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="mb-3">
        <label for="category_id" class="form-label">Category</label>
        <select
            id="category_id"
            name="category_id"
            class="form-select @error('category_id') is-invalid @enderror"
        >
            <option value="">No category</option>
            @foreach ($categories as $category)
                <option value="{{ $category->id }}" @selected((string) old('category_id', $blog?->category_id ?? '') === (string) $category->id)>
                    {{ $category->name }}
                </option>
            @endforeach
        </select>
        @error('category_id')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="mb-3">
        <label for="title" class="form-label">Title</label>
        <input
            type="text"
            id="title"
            name="title"
            value="{{ old('title', $blog?->title ?? '') }}"
            class="form-control @error('title') is-invalid @enderror"
            required
        >
        @error('title')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="mb-3">
        <label for="description" class="form-label">Description</label>
        <input
            type="text"
            id="description"
            name="description"
            value="{{ old('description', $blog?->description ?? '') }}"
            class="form-control @error('description') is-invalid @enderror"
        >
        @error('description')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    @if (collect($tags)->isNotEmpty())
        <fieldset class="mb-3">
            <legend class="form-label fs-6">Tags</legend>
            <div class="d-flex flex-wrap gap-3">
                @foreach ($tags as $tag)
                    <div class="form-check">
                        <input
                            class="form-check-input"
                            type="checkbox"
                            name="tags[]"
                            id="tag-{{ $tag->id }}"
                            value="{{ $tag->id }}"
                            @checked($selected->contains((int) $tag->id))
                        >
                        <label class="form-check-label" for="tag-{{ $tag->id }}">{{ $tag->name }}</label>
                    </div>
                @endforeach
            </div>
            @error('tags')
                <div class="text-danger small">{{ $message }}</div>
            @enderror
            @error('tags.*')
                <div class="text-danger small">{{ $message }}</div>
            @enderror
        </fieldset>
    @endif

    <div class="mb-3">
        <label class="form-label" for="editor">Body</label>
        <div id="editor">{!! $bodyValue !!}</div>
        <input type="hidden" name="body" id="body" value="{{ $bodyValue }}">
        @error('body')
            <div class="text-danger small mt-1">{{ $message }}</div>
        @enderror
    </div>

    <div class="d-flex gap-2">
        <button type="submit" class="btn btn-dark">{{ $isEdit ? 'Save changes' : 'Publish blog' }}</button>
        <a href="/blogs" class="btn btn-outline-secondary">Cancel</a>
    </div>
</form>
