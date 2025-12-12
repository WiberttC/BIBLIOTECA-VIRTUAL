@props(['active'])

@php
$classes = ($active ?? false)
            ? 'flex items-center px-4 py-3 bg-gray-200 dark:bg-dark-secondary border-l-4 border-accent-cyan text-text-light-primary dark:text-text-primary font-semibold rounded-lg shadow-md dark:shadow-glow-cyan transition-all duration-200'
            : 'flex items-center px-4 py-3 border-l-4 border-transparent text-text-light-secondary dark:text-text-secondary hover:text-text-light-primary dark:hover:text-text-primary hover:bg-gray-200 dark:hover:bg-dark-tertiary hover:border-accent-cyan-dark dark:hover:border-accent-cyan-dark rounded-lg transition-all duration-200';
@endphp

<a {{ $attributes->merge(['class' => $classes]) }}>
    {{ $slot }}
</a>
