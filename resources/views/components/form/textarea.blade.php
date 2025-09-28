@props([
    'label' => '',
    'name',
    'value' => '',
    'disabled' => false,
])

<div>
    @if ($label)
        <label for="{{ $name }}" class="block text-sm font-medium text-gray-700">{{ $label }}</label>
    @endif

    <textarea
        name="{{ $name }}"
        id="{{ $name }}"
        @if($disabled) disabled @endif
        {{ $attributes->merge(['class' => 'w-full px-4 py-2 border rounded-md focus:ring-2 focus:ring-indigo-500']) }}
    >{{ old($name, $value) }}</textarea>
</div>
