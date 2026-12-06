@php
  $mobile = $mobile ?? false;

  $items = [
    [
      'label' => 'Ringkasan',
      'route' => 'admin.dashboard',
      'match' => 'admin.dashboard',
      'icon' => 'M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z',
    ],
    [
      'label' => 'Projects',
      'route' => 'admin.projects.index',
      'match' => 'admin.projects.*',
      'icon' => 'M3 7v10a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-6l-2-2H5a2 2 0 00-2 2z',
    ],
    [
      'label' => 'Skills',
      'route' => 'admin.skills.index',
      'match' => 'admin.skills.*',
      'icon' => 'M13 10V3L4 14h7v7l9-11h-6z',
    ],
    [
      'label' => 'Memories',
      'route' => 'admin.memories.index',
      'match' => 'admin.memories.*',
      'icon' => 'M4 16l4.6-4.6a2 2 0 012.8 0L16 16m-2-2l1.6-1.6a2 2 0 012.8 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z',
    ],
    [
      'label' => 'Certificates',
      'route' => 'admin.certificates.index',
      'match' => 'admin.certificates.*',
      'icon' => 'M12 15a6 6 0 100-12 6 6 0 000 12zm-3 4.5L12 17l3 2.5V14.5a8 8 0 01-6 0v5z',
    ],
    [
      'label' => 'Awards',
      'route' => 'admin.awards.index',
      'match' => 'admin.awards.*',
      'icon' => 'M8 21h8m-4-4v4m-5-18h10v5a5 5 0 01-10 0V3zm10 2h3v2a3 3 0 01-3 3M7 5H4v2a3 3 0 003 3',
    ],
    [
      'label' => 'Pesan',
      'route' => 'admin.messages.index',
      'match' => 'admin.messages.*',
      'icon' => 'M3 8l9 6 9-6M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z',
    ],
  ];
@endphp

@foreach ($items as $item)
  @php $active = request()->routeIs($item['match']); @endphp

  @if (Route::has($item['route']))
    <a href="{{ route($item['route']) }}" @if ($active) aria-current="page" @endif
      class="{{ $mobile ? 'mobile-link ' : '' }}flex items-center gap-3 rounded-lg px-3 py-2 text-sm transition {{ $active ? 'bg-brand-100 font-semibold text-brand-800 dark:bg-brand-900/40 dark:text-brand-300' : 'font-medium text-gray-600 hover:bg-gray-100 dark:text-gray-300 dark:hover:bg-gray-800' }}">
      <svg class="h-5 w-5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
        <path stroke-linecap="round" stroke-linejoin="round" d="{{ $item['icon'] }}" />
      </svg>
      {{ $item['label'] }}
    </a>
  @else
    <span class="flex cursor-not-allowed items-center gap-3 rounded-lg px-3 py-2 text-sm font-medium text-gray-400 dark:text-gray-600" title="Segera tersedia">
      <svg class="h-5 w-5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
        <path stroke-linecap="round" stroke-linejoin="round" d="{{ $item['icon'] }}" />
      </svg>
      {{ $item['label'] }}
      <span class="ml-auto text-xs">Segera</span>
    </span>
  @endif
@endforeach