@extends('common.main')

@section('title', 'Users — MyBlog')

@section('content')
@php
    $q = $q ?? request('q');
    $status_id = $status_id ?? request('status_id');
    $statuses = $statuses ?? collect();
@endphp

<div class="d-flex justify-content-between align-items-center mb-3">
    <h1 class="h3 mb-0">Users</h1>
    <a href="/users/create" class="btn btn-dark">Add user</a>
</div>

<form method="GET" action="/users" class="row g-2 align-items-end mb-3">
    <div class="col-md-5">
        <label for="q" class="form-label">Search</label>
        <input type="text" id="q" name="q" class="form-control" value="{{ $q }}" placeholder="Name or email">
    </div>
    <div class="col-md-4">
        <label for="status_id" class="form-label">Status</label>
        <select id="status_id" name="status_id" class="form-select">
            <option value="">All statuses</option>
            @foreach ($statuses as $status)
                <option value="{{ $status->id }}" @selected((string) $status_id === (string) $status->id)>
                    {{ $status->name }}
                </option>
            @endforeach
        </select>
    </div>
    <div class="col-md-3 d-flex gap-2">
        <button type="submit" class="btn btn-primary">Filter</button>
        <a href="/users" class="btn btn-outline-secondary">Reset</a>
    </div>
</form>

<div class="table-responsive">
    <table class="table align-middle">
        <thead>
            <tr>
                <th scope="col">Name</th>
                <th scope="col">Email</th>
                <th scope="col">Status</th>
                <th scope="col">Blogs</th>
                <th scope="col" class="text-end">Actions</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($users as $user)
                <tr>
                    <td>{{ $user->full_name }}</td>
                    <td>{{ $user->email }}</td>
                    <td><x-status-badge :status="$user->status" /></td>
                    <td>
                        <span class="badge rounded-pill bg-primary-subtle text-primary-emphasis">
                            {{ $user->blogs_count ?? 0 }} posts
                        </span>
                    </td>
                    <td class="text-end">
                        <a href="/users/{{ $user->id }}/edit" class="btn btn-sm btn-outline-primary">Edit</a>
                        <button type="button" class="btn btn-sm btn-outline-danger" data-bs-toggle="modal" data-bs-target="#deleteUser{{ $user->id }}">
                            Delete
                        </button>
                        <x-confirm-delete-modal
                            :id="'deleteUser'.$user->id"
                            :action="url('/users/'.$user->id)"
                            title="Delete this user?"
                            message="Are you sure you want to delete this user? They will be moved to Trash and can still be restored later."
                            confirm="Delete"
                        />
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="5">No user found</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>

@if (method_exists($users, 'links'))
    <div class="d-flex justify-content-center">
        {{ $users->appends(request()->query())->links('pagination::bootstrap-5') }}
    </div>
@endif
@endsection
