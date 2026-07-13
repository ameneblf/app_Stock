@php
    $colorMap = [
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
    $colorHex = $colorMap[$color ?? ''] ?? $color ?? '#dee2e6';
    $colorHex = preg_match('/^#[0-9a-fA-F]{6}$/', $colorHex) ? $colorHex : '#dee2e6';
@endphp

@if($color)
    <span class="stone-color-pill" title="{{ $color }}">
        <span class="stone-color-pill-swatch" style="background: {{ $colorHex }};"></span>
    </span>
@else
    <span class="text-muted">—</span>
@endif
