@props([
    'active' => false
])
<a {{ $attributes }}
    class="{{ $active ? 'bg-gray-700 text-gray-300 hover:text-white' : 'bg-gray-800 text-white' }} rounded-md px-2 font-medium"
    aria-current="{{ $active ? 'page' : false }}">{{ $slot }}</a>
