@props(['name', 'label', 'options' => [], 'selected' => null, 'hint' => null, 'disabled' => false])

<div>
    <label for="{{ $name }}" class="mb-1.5 block text-sm font-medium">{{ $label }}</label>
    <select id="{{ $name }}" name="{{ $name }}" @if ($disabled) disabled @endif
            class="w-full rounded-xl border border-neutral-300 bg-white px-4 py-2.5 text-sm outline-none transition focus:border-neutral-900 {{ ($errors->has($name)) ? 'border-red-400' : '' }}">
        @foreach ($options as $optionValue => $optionText)
            <option value="{{ $optionValue }}" @selected((string) old($name, $selected) === (string) $optionValue)>{{ $optionText }}</option>
        @endforeach
    </select>
    @if ($hint)
        <p class="mt-1 text-xs text-neutral-400">{{ $hint }}</p>
    @endif
    @error($name)<p class="mt-1 text-xs font-medium text-red-600">{{ $message }}</p>@enderror
</div>
