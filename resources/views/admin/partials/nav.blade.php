{{-- Navigasi antar halaman admin panel --}}
@php
    $adminNav = [
        ['route' => 'admin.approvals.index', 'label' => 'Approvals', 'match' => 'admin.approvals*'],
        ['route' => 'admin.riders.index', 'label' => 'Riders', 'match' => 'admin.riders*'],
        ['route' => 'admin.events.index', 'label' => 'Rides & Events', 'match' => 'admin.events*'],
        ['route' => 'admin.forum.index', 'label' => 'Forum Dispatch', 'match' => 'admin.forum*'],
    ];
@endphp
<nav class="flex flex-wrap bg-surface border border-gray-200 divide-x divide-gray-200">
    @foreach ($adminNav as $item)
        <a href="{{ route($item['route']) }}"
           class="px-4 py-2.5 font-label text-label-sm uppercase transition-colors {{ request()->routeIs($item['match']) ? 'bg-secondary text-white' : 'text-gray-500 hover:text-gray-900 hover:bg-surface-container-low' }}">
            {{ $item['label'] }}
        </a>
    @endforeach
</nav>
