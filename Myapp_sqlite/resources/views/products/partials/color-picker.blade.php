@php
    $namedColors = [
        'Blanc' => '#f8f9fa',
        'Noir' => '#212529',
        'Gris' => '#868e96',
        'Beige' => '#d8c3a5',
        'Marron' => '#8b5e3c',
        'Rouge' => '#c92a2a',
        'Vert' => '#2f9e44',
        'Bleu' => '#1971c2',
        'Jaune' => '#f59f00',
        'Rose' => '#d6336c',
    ];

    $selectedColor = $selectedColor ?: '#f8f9fa';
    $selectedColor = $namedColors[$selectedColor] ?? $selectedColor;
    $selectedColor = preg_match('/^#[0-9a-fA-F]{6}$/', $selectedColor) ? strtolower($selectedColor) : '#f8f9fa';
@endphp

<div class="stone-color-picker @error('color') is-invalid @enderror" data-color-picker>
    <label class="stone-color-native" title="{{ __('app.color') }}">
        <input type="color" value="{{ $selectedColor }}" data-color-native>
        <span style="background: {{ $selectedColor }};" data-color-preview></span>
    </label>
    <input type="text"
           name="color"
           value="{{ $selectedColor }}"
           class="form-control stone-color-value"
           pattern="^#[0-9a-fA-F]{6}$"
           maxlength="7"
           data-color-value>
</div>

@once
@push('scripts')
<script>
    document.querySelectorAll('[data-color-picker]').forEach((picker) => {
        const nativeInput = picker.querySelector('[data-color-native]');
        const textInput = picker.querySelector('[data-color-value]');
        const preview = picker.querySelector('[data-color-preview]');

        function normalizeColor(value) {
            value = (value || '').trim();
            if (!value.startsWith('#')) {
                value = '#' + value;
            }
            return /^#[0-9a-fA-F]{6}$/.test(value) ? value.toLowerCase() : null;
        }

        function setColor(value, syncNative = true) {
            const color = normalizeColor(value);
            if (!color) {
                return;
            }
            textInput.value = color;
            preview.style.background = color;
            if (syncNative) {
                nativeInput.value = color;
            }
        }

        nativeInput.addEventListener('input', () => setColor(nativeInput.value, false));
        textInput.addEventListener('input', () => setColor(textInput.value));
        setColor(textInput.value);
    });
</script>
@endpush
@endonce
