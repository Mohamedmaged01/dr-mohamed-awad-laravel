@props(['label' => null, 'error' => null, 'hint' => null])

@php
    $name = $attributes->get('name');
    $id = $attributes->get('id') ?? $name;
    $required = $attributes->has('required');

    $classes = \TailwindMerge\Laravel\Facades\TailwindMerge::merge(
        'w-full px-4 py-3 border rounded-lg transition-all duration-300',
        'bg-white dark:bg-gray-800',
        'border-gray-200 dark:border-gray-700',
        'text-gray-900 dark:text-white',
        'placeholder:text-gray-400 dark:placeholder:text-gray-500',
        'focus:outline-none focus:ring-2 focus:ring-medical-blue focus:border-transparent',
        isset($leftIcon) ? 'ps-10' : '',
        isset($rightIcon) ? 'pe-10' : '',
        $error ? 'border-red-500 focus:ring-red-500' : '',
        $attributes->get('class')
    );
@endphp

<div class="w-full">
    @if($label)
        <label
            for="{{ $id }}"
            class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1.5"
        >{{ $label }}@if($required)<span class="text-red-500 mr-1">*</span>@endif</label>
    @endif
    <div class="relative">
        @isset($leftIcon)
            <div class="absolute inset-y-0 start-0 flex items-center ps-3 pointer-events-none text-gray-400">
                {{ $leftIcon }}
            </div>
        @endisset
        <input
            @if($id) id="{{ $id }}" @endif
            {{ $attributes->except(['class', 'id']) }}
            class="{{ $classes }}"
        />
        @isset($rightIcon)
            <div class="absolute inset-y-0 end-0 flex items-center pe-3 text-gray-400">
                {{ $rightIcon }}
            </div>
        @endisset
    </div>
    @if($hint && !$error)
        <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">{{ $hint }}</p>
    @endif
    @if($error)
        <p class="mt-1 text-sm text-red-500">{{ $error }}</p>
    @endif
</div>
