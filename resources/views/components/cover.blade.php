@props(['material'])

@php
    $words = preg_split('/\s+/', trim($material->title));
    $initials = strtoupper(mb_substr($words[0] ?? '', 0, 1) . mb_substr($words[1] ?? '', 0, 1));
    $palette = 'g' . (($material->id % 4) + 1);
@endphp

<div class="mat-thumb {{ $material->cover_url ? 'has-img' : 'auto ' . $palette }}">
    @if ($material->cover_url)
        <img src="{{ $material->cover_url }}" alt="{{ $material->title }}" loading="lazy">
    @else
        <span class="auto-initial">{{ $initials }}</span>
    @endif
    <b>{{ strtoupper($material->file_type) }}</b>
</div>