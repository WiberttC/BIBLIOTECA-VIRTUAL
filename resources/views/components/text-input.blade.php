@props(['disabled' => false])

<input @disabled($disabled) {{ $attributes->merge(['class' => 'bg-white dark:bg-dark-primary border-2 border-gray-300 dark:border-accent-cyan-dark text-text-light-primary dark:text-text-primary placeholder-gray-400 dark:placeholder-text-tertiary focus:border-accent-cyan focus:ring-4 focus:ring-accent-cyan focus:ring-opacity-30 rounded-lg shadow-sm transition-all duration-200']) }}>
