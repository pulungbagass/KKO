@props([
    'label' => '',
    'name',
    'type' => 'text',
    'value' => '',
    'disabled' => false,
])

<div>
    @if ($label)
        <label for="{{ $name }}" class="block text-sm font-medium text-gray-700">{{ $label }}</label>
    @endif

    <input
        type="{{ $type }}"
        name="{{ $name }}"
        id="{{ $name }}"
        value="{{ old($name, $value) }}"
        @if($disabled) disabled @endif
        {{ $attributes->merge(['class' => 'w-full px-4 py-2 border rounded-md focus:ring-2 focus:ring-indigo-500']) }}
    />
</div>
