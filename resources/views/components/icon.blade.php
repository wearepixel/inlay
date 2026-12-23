{{--
    Inlay's own inline SVG icon set - no build step, no CDN, no icon font.
    A fixed, hand-picked set of paths keyed by name; $name is always a
    literal string from the package's own views, never user- or
    section-supplied, so echoing its path unescaped carries no injection risk.
--}}
@props(['name', 'size' => 16])
@php
    $paths = [
        'duplicate' => '<rect x="8" y="8" width="12" height="12" rx="2"/><path d="M16 8V6a2 2 0 0 0-2-2H6a2 2 0 0 0-2 2v8a2 2 0 0 0 2 2h2"/>',
        'trash' => '<path d="M4 6h16"/><path d="M9 6V4a2 2 0 0 1 2-2h2a2 2 0 0 1 2 2v2"/><path d="M6 6l1 14a2 2 0 0 0 2 2h6a2 2 0 0 0 2-2l1-14"/><path d="M10 11v6"/><path d="M14 11v6"/>',
        'grip' => '<circle cx="9" cy="6" r="1"/><circle cx="9" cy="12" r="1"/><circle cx="9" cy="18" r="1"/><circle cx="15" cy="6" r="1"/><circle cx="15" cy="12" r="1"/><circle cx="15" cy="18" r="1"/>',
        'bold' => '<path d="M7 5h6a3.5 3.5 0 0 1 0 7H7z"/><path d="M7 12h7a3.5 3.5 0 0 1 0 7H7z"/>',
        'italic' => '<path d="M11 5h6"/><path d="M7 19h6"/><path d="M14 5l-4 14"/>',
        'underline' => '<path d="M7 4v7a5 5 0 0 0 10 0V4"/><path d="M6 20h12"/>',
        'link' => '<path d="M10 14a4 4 0 0 0 5.7 0l3.5-3.5a4 4 0 0 0-5.7-5.7L12 6.3"/><path d="M14 10a4 4 0 0 0-5.7 0l-3.5 3.5a4 4 0 0 0 5.7 5.7L12 17.7"/>',
        'list' => '<path d="M9 6h11M9 12h11M9 18h11"/><path d="M4.5 6h.01M4.5 12h.01M4.5 18h.01"/>',
        'list-ordered' => '<path d="M10 6h10M10 12h10M10 18h10"/><path d="M4 5l1.5-1v5"/><path d="M4 15.5a1.3 1.3 0 0 1 2.5.5c0 1-2.5 2-2.5 3h2.6"/>',
        'quote' => '<path d="M10 7H5v6h5z"/><path d="M10 13c0 2-1 3.5-3 4"/><path d="M19 7h-5v6h5z"/><path d="M19 13c0 2-1 3.5-3 4"/>',
        'undo' => '<path d="M8 5L4 9l4 4"/><path d="M4 9h10a5.5 5.5 0 0 1 0 11h-3"/>',
        'redo' => '<path d="M16 5l4 4-4 4"/><path d="M20 9H10a5.5 5.5 0 0 0 0 11h3"/>',
        'plus' => '<path d="M12 5v14"/><path d="M5 12h14"/>',
        'pencil' => '<path d="M4 20h4L19 9l-4-4L4 16v4z"/><path d="M13.5 6.5l4 4"/>',
        'external-link' => '<path d="M14 4h6v6"/><path d="M20 4l-9 9"/><path d="M18 14v5a1 1 0 0 1-1 1H5a1 1 0 0 1-1-1V7a1 1 0 0 1 1-1h5"/>',
        'unlink' => '<path d="M9 15l-2 2a3.5 3.5 0 0 1-5-5l3-3a3.5 3.5 0 0 1 2.5-1"/><path d="M15 9l2-2a3.5 3.5 0 0 1 5 5l-3 3a3.5 3.5 0 0 1-2.5 1"/><path d="M4 4l16 16"/>',
        'chevron-down' => '<path d="M6 9l6 6 6-6"/>',
        'chevron-left' => '<path d="M15 18l-6-6 6-6"/>',
        'arrow-left' => '<path d="M19 12H5"/><path d="M11 18l-6-6 6-6"/>',
        'search' => '<circle cx="11" cy="11" r="7"/><path d="M21 21l-4.3-4.3"/>',
        'refresh' => '<path d="M21 12a9 9 0 1 1-3-6.7"/><path d="M21 3v6h-6"/>',
        'lock' => '<rect x="5" y="11" width="14" height="9" rx="2"/><path d="M8 11V7a4 4 0 0 1 8 0v4"/>',
        'close' => '<path d="M18 6 6 18"/><path d="M6 6l12 12"/>',
        'globe' => '<circle cx="12" cy="12" r="9"/><path d="M3 12h18"/><path d="M12 3a15 15 0 0 1 0 18"/><path d="M12 3a15 15 0 0 0 0 18"/>',
        'keyboard' => '<rect x="3" y="6" width="18" height="12" rx="2"/><path d="M6.5 10h.01M9.5 10h.01M12.5 10h.01M15.5 10h.01M17.5 10h.01M6.5 14h11"/>',
        'image' => '<rect x="3" y="4" width="18" height="16" rx="2"/><circle cx="9" cy="10" r="1.75"/><path d="M21 16l-5.5-5.5a2 2 0 0 0-2.8 0L4 19"/>',
    ];

    $path = $paths[$name] ?? '';
@endphp
<svg
    {{ $attributes->merge(['class' => 'inlay-icon']) }}
    width="{{ $size }}"
    height="{{ $size }}"
    viewBox="0 0 24 24"
    fill="none"
    stroke="currentColor"
    stroke-width="1.75"
    stroke-linecap="round"
    stroke-linejoin="round"
    aria-hidden="true"
>{!! $path !!}</svg>
