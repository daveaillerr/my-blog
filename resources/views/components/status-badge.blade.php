@props(['status' => null])

@php
    $name = '';
    if (is_object($status)) {
        $name = (string) ($status->name ?? $status->label ?? '');
    } elseif (is_string($status) || is_numeric($status)) {
        $name = (string) $status;
    }
    $isActive = strcasecmp($name, 'Active') === 0;
    $label = $name !== '' ? $name : 'No status';
@endphp

@if ($isActive)
    <span {{ $attributes->class(['badge', 'text-bg-success']) }}>{{ $label }}</span>
@else
    <span {{ $attributes->class(['badge', 'text-bg-secondary']) }}>{{ $label }}</span>
@endif
