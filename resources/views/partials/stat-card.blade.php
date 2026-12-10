@php $hero = ! empty($hero); @endphp
<div class="card h-100 {{ $hero ? 'stat-card-hero' : '' }}">
    <div class="card-body">
        <div class="{{ $hero ? '' : 'text-muted' }}">{{ $label }}</div>
        <div class="display-6 fw-bold {{ $valueClass ?? '' }}">{{ $value }}</div>
        @if (! empty($hint))
            <div class="small {{ $hero ? '' : 'text-muted' }}">{{ $hint }}</div>
        @endif
    </div>
</div>
