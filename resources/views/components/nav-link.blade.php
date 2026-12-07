@props(['href', 'icon' => 'circle', 'active' => false])

<a href="{{ $href }}"
   class="{{ $active
       ? 'bg-green-900 text-white'
       : 'text-green-100 hover:bg-green-700 hover:text-white'
   }} flex items-center gap-3 px-3 py-2 rounded-lg text-sm font-medium transition-colors duration-150">
    @include('components.icons.' . $icon)
    {{ $slot }}
</a>
