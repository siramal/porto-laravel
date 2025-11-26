@props(['active' => false])

<a {{ $attributes }}
    class="
        px-3 py-2 text-sm font-medium rounded-md
        {{ $active 
            ? 'bg-gray-900 text-white dark:bg-gray-100 dark:text-gray-900' 
            : 'text-gray-700 hover:bg-gray-200 hover:text-gray-900 dark:text-gray-300 dark:hover:bg-gray-700 dark:hover:text-white' 
        }}
    "
    aria-current="{{ $active ? 'page' : false }}"
>
    {{ $slot }}
</a>
