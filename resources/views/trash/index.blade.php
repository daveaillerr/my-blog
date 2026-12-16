@extends('common.main')

@section('title', 'Trash — MyBlog')

@section('content')
@php
    $trashedUsers = $trashedUsers ?? collect();
    $trashedBlogs = $trashedBlogs ?? collect();
@endphp

<h1 class="h3 mb-4">Trash</h1>

<section class="mb-5">
    <h2 class="h5 mb-3">Users</h2>
    <div class="table-responsive">
        <table class="table align-middle">
            <thead>
                <tr>
                    <th>Name</th>
                    <th>Deleted</th>
                    <th class="text-end">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($trashedUsers as $user)
                    <tr>
                        <td>{{ $user->full_name }}</td>
                        <td>{{ optional($user->deleted_at)->diffForHumans() ?? $user->deleted_at }}</td>
                        <td class="text-end">
                            <form method="POST" action="{{ url('/trash/users/'.$user->id.'/restore') }}" class="d-inline">
                                @csrf
                                @method('PATCH')
                                <button type="submit" class="btn btn-sm btn-outline-primary">Restore</button>
                            </form>
                            <button type="button" class="btn btn-sm btn-outline-danger" data-bs-toggle="modal" data-bs-target="#deleteForeverUser{{ $user->id }}">
                                Delete forever
                            </button>
                            <x-confirm-delete-modal
                                :id="'deleteForeverUser'.$user->id"
                                :action="url('/trash/users/'.$user->id)"
                                title="Delete this user forever?"
                                message="Are you sure? This user will be permanently removed and cannot be restored. Their blogs and comments will also be removed."
                                confirm="Delete forever"
                            />
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="3" class="text-muted">No trashed users</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</section>

<section>
    <h2 class="h5 mb-3">Blogs</h2>
    <div class="table-responsive">
        <table class="table align-middle">
            <thead>
                <tr>
                    <th>Title</th>
                    <th>Author</th>
                    <th>Deleted</th>
                    <th class="text-end">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($trashedBlogs as $blog)
                    @php
                        $authorModel = is_object($blog->users ?? null) ? $blog->users : (is_object($blog->author ?? null) ? $blog->author : null);
                        $authorName = $authorModel->full_name ?? 'Unknown';
                    @endphp
                    <tr>
                        <td>{{ $blog->title }}</td>
                        <td>{{ $authorName }}</td>
                        <td>{{ optional($blog->deleted_at)->diffForHumans() ?? $blog->deleted_at }}</td>
                        <td class="text-end">
                            <form method="POST" action="{{ url('/trash/blogs/'.$blog->id.'/restore') }}" class="d-inline">
                                @csrf
                                @method('PATCH')
                                <button type="submit" class="btn btn-sm btn-outline-primary">Restore</button>
                            </form>
                            <button type="button" class="btn btn-sm btn-outline-danger" data-bs-toggle="modal" data-bs-target="#deleteForeverBlog{{ $blog->id }}">
                                Delete forever
                            </button>
                            <x-confirm-delete-modal
                                :id="'deleteForeverBlog'.$blog->id"
                                :action="url('/trash/blogs/'.$blog->id)"
                                title="Delete this blog forever?"
                                message="Are you sure? This blog will be permanently removed and cannot be restored."
                                confirm="Delete forever"
                            />
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" class="text-muted">No trashed blogs</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</section>
@endsection
