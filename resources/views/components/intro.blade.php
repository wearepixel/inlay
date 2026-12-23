@props(['text'])
@if ($text !== '')
    <p {{ $attributes->merge(['class' => 'inlay-intro']) }}>{{ $text }}</p>
@endif
