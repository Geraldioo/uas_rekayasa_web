@props(['name', 'label', 'type' => 'text', 'value' => null, 'icon' => null])
<div class="mb-3">
    <label for="{{ $name }}" class="form-label">{{ $label }}</label>
    <div class="field-wrap">
        @if ($icon)
            <i class="bi {{ $icon }} field-icon"></i>
        @endif
        <input type="{{ $type }}" id="{{ $name }}" name="{{ $name }}" value="{{ old($name, $value) }}"
               class="form-control {{ $icon ? 'has-icon' : '' }} @error($name) is-invalid @enderror"
               {{ $attributes }}>
        @if ($type === 'password')
            <button type="button" class="pass-toggle" tabindex="-1" aria-label="Tampilkan kata sandi"><i class="bi bi-eye"></i></button>
        @endif
    </div>
    @error($name)
        <div class="invalid-feedback d-block">{{ $message }}</div>
    @enderror
</div>
