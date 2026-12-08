@if (\App\Support\ChristmasTheme::isActive())
    <span class="manstec-ornament manstec-ornament--{{ $ornament }} manstec-ornament--{{ $position ?? 'right' }}" aria-hidden="true"></span>
@endif
