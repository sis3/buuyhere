@php
    $map = ['pending' => 'warn', 'processing' => 'info', 'shipped' => 'info', 'delivered' => 'ok', 'completed' => 'ok', 'cancelled' => 'danger'];
@endphp
<span class="ad-pill ad-pill--{{ $map[$status] ?? 'muted' }}">{{ $label ?? $status }}</span>
