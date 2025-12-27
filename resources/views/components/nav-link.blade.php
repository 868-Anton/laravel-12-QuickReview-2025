@props(['active' => false])

<a {{ $attributes->class([
    'text-gray-600 hover:text-laravel font-medium transition duration-150 ease-in-out',
    'text-laravel' => $active
]) }}>
    {{ $slot }}
</a>