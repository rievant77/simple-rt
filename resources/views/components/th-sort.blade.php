@props(['sort', 'label'])

@php
    $currentSort = request('sort');
    $currentOrder = request('order', 'asc');
    $nextOrder = ($currentSort === $sort && $currentOrder === 'asc') ? 'desc' : 'asc';
    $url = request()->fullUrlWithQuery(['sort' => $sort, 'order' => $nextOrder]);
@endphp

<th {{ $attributes->merge(['class' => 'px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider cursor-pointer hover:bg-gray-100 transition group']) }}
    onclick="window.location.href='{{ $url }}'">
    <div class="flex items-center justify-between">
        <span>{{ $label }}</span>
        <span class="ml-1 text-gray-400">
            @if($currentSort === $sort)
                @if($currentOrder === 'asc')
                    <i class="fas fa-sort-up text-blue-600"></i>
                @else
                    <i class="fas fa-sort-down text-blue-600"></i>
                @endif
            @else
                <i class="fas fa-sort opacity-0 group-hover:opacity-50 transition"></i>
            @endif
        </span>
    </div>
</th>
