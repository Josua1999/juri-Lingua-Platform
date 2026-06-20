@props(['active'])

@php
$classes = ($active ?? false)
            ? 'inline-flex items-center px-1 pt-1 border-b-2 border-[#537A7A] dark:border-[#82A6A4] text-sm font-semibold leading-5 text-[#0B1330] dark:text-slate-100 focus:outline-none focus:border-[#0B1330] transition duration-150 ease-in-out'
            : 'inline-flex items-center px-1 pt-1 border-b-2 border-transparent text-sm font-medium leading-5 text-slate-500 dark:text-slate-400 hover:text-[#0B1330] dark:hover:text-slate-200 hover:border-[#537A7A]/35 dark:hover:border-slate-700 focus:outline-none transition duration-150 ease-in-out';
@endphp

<a {{ $attributes->merge(['class' => $classes]) }}>
    {{ $slot }}
</a>
