{{-- Expects $heading and $intro, which a host may set in its translations. Either may be empty. --}}
@if ($heading !== '' || $intro !== '')
    <div class="inlay-panel__header">
        @if ($heading !== '')
            <h2 class="inlay-panel__title">{{ $heading }}</h2>
        @endif
        <x-inlay::intro :text="$intro" />
    </div>
@endif
