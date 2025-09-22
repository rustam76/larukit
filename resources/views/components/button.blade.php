@php
    // Flowbite button color variants (solid)
    $solidVariants = [
        'primary' => 'text-white bg-blue-700 hover:bg-blue-800 focus:ring-4 focus:ring-blue-300 dark:bg-blue-600 dark:hover:bg-blue-700 dark:focus:ring-blue-800',
        'alternative' => 'text-gray-900 bg-white border border-gray-200 hover:bg-gray-100 hover:text-blue-700 focus:z-10 focus:ring-4 focus:ring-gray-200 dark:focus:ring-gray-700 dark:bg-gray-800 dark:text-gray-400 dark:border-gray-600 dark:hover:text-white dark:hover:bg-gray-700',
        'dark' => 'text-white bg-gray-800 hover:bg-gray-900 focus:ring-4 focus:ring-gray-300 dark:bg-gray-800 dark:hover:bg-gray-700 dark:focus:ring-gray-700 dark:border-gray-700',
        'light' => 'text-gray-900 bg-white border border-gray-300 hover:bg-gray-100 focus:ring-4 focus:ring-cyan-200 dark:bg-gray-800 dark:text-white dark:border-gray-600 dark:hover:bg-gray-700 dark:hover:border-gray-600 dark:focus:ring-gray-700',
        'green' => 'text-white bg-green-700 hover:bg-green-800 focus:ring-4 focus:ring-green-300 dark:bg-green-600 dark:hover:bg-green-700 dark:focus:ring-green-800',
        'red' => 'text-white bg-red-700 hover:bg-red-800 focus:ring-4 focus:ring-red-300 dark:bg-red-600 dark:hover:bg-red-700 dark:focus:ring-red-900',
        'yellow' => 'text-white bg-yellow-400 hover:bg-yellow-500 focus:ring-4 focus:ring-yellow-300 dark:focus:ring-yellow-900',
        'purple' => 'text-white bg-purple-700 hover:bg-purple-800 focus:ring-4 focus:ring-purple-300 dark:bg-purple-600 dark:hover:bg-purple-700 dark:focus:ring-purple-900',
    ];

    // Flowbite button outline variants
    $outlineVariants = [
        'primary' => 'text-blue-700 hover:text-white border border-blue-700 hover:bg-blue-800 focus:ring-4 focus:ring-blue-300 dark:border-blue-500 dark:text-blue-500 dark:hover:text-white dark:hover:bg-blue-500 dark:focus:ring-blue-800',
        'dark' => 'text-gray-900 hover:text-white border border-gray-800 hover:bg-gray-900 focus:ring-4 focus:ring-gray-300 dark:border-gray-600 dark:text-gray-400 dark:hover:text-white dark:hover:bg-gray-600 dark:focus:ring-gray-800',
        'green' => 'text-green-700 hover:text-white border border-green-700 hover:bg-green-800 focus:ring-4 focus:ring-green-300 dark:border-green-500 dark:text-green-500 dark:hover:text-white dark:hover:bg-green-600 dark:focus:ring-green-800',
        'red' => 'text-red-700 hover:text-white border border-red-700 hover:bg-red-800 focus:ring-4 focus:ring-red-300 dark:border-red-500 dark:text-red-500 dark:hover:text-white dark:hover:bg-red-600 dark:focus:ring-red-900',
        'yellow' => 'text-yellow-400 hover:text-white border border-yellow-400 hover:bg-yellow-500 focus:ring-4 focus:ring-yellow-300 dark:border-yellow-300 dark:text-yellow-300 dark:hover:text-white dark:hover:bg-yellow-400 dark:focus:ring-yellow-900',
        'purple' => 'text-purple-700 hover:text-white border border-purple-700 hover:bg-purple-800 focus:ring-4 focus:ring-purple-300 dark:border-purple-400 dark:text-purple-400 dark:hover:text-white dark:hover:bg-purple-500 dark:focus:ring-purple-900',
    ];
    
    // Flowbite button sizes
    $sizeVariants = [
        'xs' => 'px-3 py-2 text-xs',
        'sm' => 'px-3 py-2 text-sm',
        'base' => 'px-5 py-2.5 text-sm',
        'lg' => 'px-5 py-3 text-base',
        'xl' => 'px-6 py-3.5 text-base',
    ];
    
    // Get attributes
    $variant = $attributes->get('variant', 'primary');
    $size = $attributes->get('size', 'base');
    $outline = $attributes->get('outline', false);
    
    // Determine color classes based on outline or solid
    if ($outline) {
        $colorClasses = $outlineVariants[$variant] ?? $outlineVariants['primary'];
    } else {
        $colorClasses = $solidVariants[$variant] ?? $solidVariants['primary'];
    }
    
    $sizeClasses = $sizeVariants[$size] ?? $sizeVariants['base'];
@endphp

<button
    wire:key="{{ $uuid }}"
    {{ $attributes->whereDoesntStartWith(['class', 'variant', 'size', 'outline'])->merge(['type' => 'button']) }}
    {{ $attributes->class([
        'inline-flex items-center justify-center gap-2 font-medium rounded-lg focus:outline-none transition-all duration-200',
        $sizeClasses,
        $colorClasses => !$attributes->has('class') || !str_contains($attributes->get('class'), 'bg-'),
    ]) }}

    @if($spinner)
        wire:target="{{ $spinnerTarget() }}"
        wire:loading.attr="disabled"
    @endif
>

    <!-- SPINNER LEFT -->
    @if($spinner && !$iconRight)
        <x-heroicon-o-arrow-path wire:loading wire:target="{{ $spinnerTarget() }}" class="animate-spin w-5 h-5" />
    @endif

    <!-- ICON -->
    @if($icon)
        <span class="block" @if($spinner) wire:loading.class="hidden" wire:target="{{ $spinnerTarget() }}" @endif>
            <x-heroicon-o-{{ $icon }} class="w-5 h-5" />
        </span>
    @endif

    <!-- LABEL / SLOT -->
    @if($label)
        <span @class(["hidden lg:block" => $responsive ])>
            {{ $label }}
        </span>
        @if(strlen($badge ?? '') > 0)
            <span class="inline-flex items-center justify-center w-4 h-4 ms-2 text-xs font-semibold text-blue-800 bg-blue-200 rounded-full dark:bg-blue-900 dark:text-blue-300">{{ $badge }}</span>
        @endif
    @else
        {{ $slot }}
    @endif

    <!-- ICON RIGHT -->
    @if($iconRight)
        <span class="block" @if($spinner) wire:loading.class="hidden" wire:target="{{ $spinnerTarget() }}" @endif>
            <x-heroicon-o-{{ $iconRight }} class="w-5 h-5" />
        </span>
    @endif

    <!-- SPINNER RIGHT -->
    @if($spinner && $iconRight)
        <x-heroicon-o-arrow-path wire:loading wire:target="{{ $spinnerTarget() }}" class="animate-spin w-5 h-5" />
    @endif

</button>
