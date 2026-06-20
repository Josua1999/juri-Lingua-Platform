@props(['active'])

@php
$classes = ($active ?? false)
            ? 'block w-full ps-3 pe-4 py-2 border-l-4 border-[#537A7A] dark:border-[#82A6A4] text-start text-base font-semibold text-[#0B1330] dark:text-slate-100 bg-[#537A7A]/5 dark:bg-slate-800/50 focus:outline-none transition duration-150 ease-in-out'
            : 'block w-full ps-3 pe-4 py-2 border-l-4 border-transparent text-start text-base font-medium text-gray-600 dark:text-gray-400 hover:text-[#0B1330] dark:hover:text-slate-200 hover:bg-gray-50 dark:hover:bg-gray-800 hover:border-slate-300 dark:hover:border-slate-700 focus:outline-none transition duration-150 ease-in-out';
@endphp

<a {{ $attributes->merge(['class' => $classes]) }}>
    {{ $slot }}
</a>
