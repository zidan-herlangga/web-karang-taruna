@props(['name', 'label', 'type' => 'text', 'value' => null, 'placeholder' => '', 'hint' => null, 'required' => false, 'disabled' => false])

<div>
    <label for="{{ $name }}" class="mb-1.5 block text-sm font-medium">{{ $label }}@if ($required) <span class="text-red-500">*</span>@endif</label>
    <input type="{{ $type }}" id="{{ $name }}" name="{{ $name }}" value="{{ old($name, $value) }}" placeholder="{{ $placeholder }}" @disabled($disabled)
           class="w-full rounded-xl border border-neutral-300 bg-white px-4 py-2.5 text-sm outline-none transition focus:border-neutral-900 disabled:bg-neutral-100 disabled:text-neutral-400 {{ ($errors->has($name)) ? 'border-red-400' : '' }}" />
    @if ($hint)
        <p class="mt-1 text-xs text-neutral-400">{{ $hint }}</p>
    @endif
    @error($name)<p class="mt-1 text-xs font-medium text-red-600">{{ $message }}</p>@enderror
</div>
