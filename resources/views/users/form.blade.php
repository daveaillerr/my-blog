@php
    $user = $user ?? null;
    $isEdit = filled(data_get($user, 'id'));
    $statuses = $statuses ?? collect();
    $action = $isEdit ? '/users/'.$user->id : '/users';
@endphp

<div class="d-flex justify-content-between align-items-center mb-3">
    <h1 class="h3 mb-0">{{ $isEdit ? 'Edit user' : 'Add user' }}</h1>
</div>

<form method="POST" action="{{ $action }}" class="needs-validation" novalidate>
    @csrf
    @if ($isEdit)
        @method('PUT')
    @endif

    <div class="mb-3">
        <label for="full_name" class="form-label">Name</label>
        <input
            type="text"
            id="full_name"
            name="full_name"
            value="{{ old('full_name', $user?->full_name ?? '') }}"
            class="form-control @error('full_name') is-invalid @enderror"
            required
        >
        @error('full_name')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="mb-3">
        <label for="email" class="form-label">Email</label>
        <input
            type="email"
            id="email"
            name="email"
            value="{{ old('email', $user?->email ?? '') }}"
            class="form-control @error('email') is-invalid @enderror"
            required
        >
        @error('email')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="mb-3">
        <label for="status_id" class="form-label">Status</label>
        <select
            id="status_id"
            name="status_id"
            class="form-select @error('status_id') is-invalid @enderror"
        >
            <option value="">No status</option>
            @foreach ($statuses as $status)
                <option value="{{ $status->id }}" @selected((string) old('status_id', $user?->status_id ?? '') === (string) $status->id)>
                    {{ $status->name }}
                </option>
            @endforeach
        </select>
        @error('status_id')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="d-flex gap-2">
        <button type="submit" class="btn btn-dark">{{ $isEdit ? 'Save changes' : 'Save user' }}</button>
        <a href="/users" class="btn btn-outline-secondary">Cancel</a>
    </div>
</form>
