@props(['dark' => false, 'size' => 'md'])
@php
    $iconDim = $size === 'lg' ? 38 : ($size === 'sm' ? 26 : 32);
    $fontSize = $size === 'lg' ? '1.5rem' : ($size === 'sm' ? '0.98rem' : '1.18rem');
    $textColor = $dark ? '#0A1A4A' : '#FFFFFF';
    $accentColor = '#F5B700';
@endphp
<span class="d-inline-flex align-items-center" style="gap:10px; line-height:1;">
  <svg width="{{ $iconDim }}" height="{{ $iconDim }}" viewBox="0 0 40 40" fill="none" xmlns="http://www.w3.org/2000/svg" style="flex-shrink:0;">
    <rect width="40" height="40" rx="10" fill="{{ $dark ? '#0A1A4A' : 'rgba(255,255,255,0.12)' }}"/>
    <path d="M27.8 14.2C26.1 11.9 23.4 10.5 20.3 10.5C15 10.5 10.8 14.7 10.8 20C10.8 25.3 15 29.5 20.3 29.5C23.5 29.5 26.3 28 28 25.6L24.5 23.1C23.6 24.4 22.1 25.2 20.3 25.2C17.4 25.2 15.1 22.9 15.1 20C15.1 17.1 17.4 14.8 20.3 14.8C22 14.8 23.5 15.6 24.4 16.8L27.8 14.2Z" fill="#FFFFFF"/>
    <path d="M24.2 10.2L29.6 10.2L26.8 14.6L21.4 14.6L24.2 10.2Z" fill="{{ $accentColor }}"/>
  </svg>
  <span style="font-family:'Plus Jakarta Sans','Nunito',sans-serif; font-weight:800; font-size:{{ $fontSize }}; letter-spacing:-0.02em; color:{{ $textColor }};">
    Cin<span style="color:{{ $accentColor }};">&eacute;</span>polis
  </span>
</span>