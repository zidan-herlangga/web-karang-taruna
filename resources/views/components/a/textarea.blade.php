@props(['name', 'label', 'value' => null, 'rows' => 4, 'placeholder' => '', 'hint' => null])

<div>
    <label for="{{ $name }}" class="mb-1.5 block text-sm font-medium">{{ $label }}</label>
    <textarea id="{{ $name }}" name="{{ $name }}" rows="{{ $rows }}" placeholder="{{ $placeholder }}"
              class="w-full rounded-xl border border-neutral-300 bg-white px-4 py-2.5 text-sm outline-none transition focus:border-neutral-900 {{ ($errors->has($name)) ? 'border-red-400' : '' }}">{{ old($name, $value) }}</textarea>
    @if ($hint)
        <p class="mt-1 text-xs text-neutral-400">{{ $hint }}</p>
    @endif
    @error($name)<p class="mt-1 text-xs font-medium text-red-600">{{ $message }}</p>@enderror
</div>
