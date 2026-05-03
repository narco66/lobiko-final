@php
    $isActive = request()->routeIs($route . '*');
@endphp
@if(\Illuminate\Support\Facades\Route::has($route))
<a href="{{ route($route) }}"
   class="flex items-center px-3 py-2 text-sm font-medium rounded-lg transition-colors duration-150
          {{ $isActive
              ? 'bg-sky-600 text-white'
              : 'text-gray-300 hover:bg-gray-700 hover:text-white' }}">
    @include('layouts.partials.icon', ['name' => $icon, 'class' => 'w-5 h-5 mr-3 flex-shrink-0'])
    {{ $label }}
</a>
@endif
