@props(['name', 'label', 'type' => 'text', 'value' => null, 'hint' => null, 'rows' => 3])
@php
    $cls = 'mt-1 w-full rounded-xl border bg-white px-4 py-3 focus:border-navy focus:ring-0 '
         . ($errors->has($name) ? 'border-red-400' : 'border-slate-300');
@endphp
<div>
    <label for="{{ $name }}" class="block text-sm font-bold text-slate-700">{{ $label }}</label>
    @if ($type === 'textarea')
        <textarea id="{{ $name }}" name="{{ $name }}" rows="{{ $rows }}"
                  aria-invalid="{{ $errors->has($name) ? 'true' : 'false' }}"
                  {{ $attributes->merge(['class' => $cls]) }}>{{ old($name, $value) }}</textarea>
    @else
        <input id="{{ $name }}" name="{{ $name }}" type="{{ $type }}" value="{{ old($name, $value) }}"
               aria-invalid="{{ $errors->has($name) ? 'true' : 'false' }}"
               {{ $attributes->merge(['class' => $cls]) }}>
    @endif
    @if ($hint)
        <p class="mt-1 text-sm text-slate-500">{{ $hint }}</p>
    @endif
    @error($name)
        <p class="mt-1 text-sm text-red-700" role="alert">{{ $message }}</p>
    @enderror
</div>
