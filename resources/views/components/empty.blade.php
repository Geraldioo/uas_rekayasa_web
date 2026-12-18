@props(['icon' => 'bi-inbox', 'title', 'text' => null])
<div class="empty">
    <div class="empty-mark"><i class="bi {{ $icon }}"></i></div>
    <h3>{{ $title }}</h3>
    @if ($text)
        <p>{{ $text }}</p>
    @endif
    {{ $slot }}
</div>
