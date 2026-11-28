@props(['field', 'label', 'sort' => null, 'dir' => null])
@php
    $current = $sort ?? request('sort');
    $currentDir = $dir ?? request('dir', 'asc');
    $active = $current === $field;
    $next = $active && $currentDir === 'asc' ? 'desc' : 'asc';
@endphp
<a href="{{ request()->fullUrlWithQuery(['sort' => $field, 'dir' => $next, 'page' => null]) }}" class="inline-flex items-center gap-1 hover:text-emerald-700 {{ $active ? 'text-emerald-700' : '' }}">
    {{ $label }}
    <i data-lucide="{{ $active ? ($currentDir === 'asc' ? 'arrow-up' : 'arrow-down') : 'arrow-up-down' }}" class="h-3.5 w-3.5"></i>
</a>
