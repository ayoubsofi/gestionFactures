@props([
    'name',
    'label',
    'type' => 'text',
    'value' => null,
    'required' => false,
    'step' => null,
])

<div class="mb-3">
    <label for="{{ $name }}" class="form-label">{{ $label }}</label>
    <input
        type="{{ $type }}"
        name="{{ $name }}"
        id="{{ $name }}"
        class="form-control"
        value="{{ old($name, $value) }}"
        @if($step) step="{{ $step }}" @endif
        @if($required) required @endif
    >
</div>
