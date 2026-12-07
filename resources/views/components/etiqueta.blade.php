@props(['tipo' => 'venda'])

<span {{ $attributes->class(['etiqueta', 'etiqueta-' . $tipo]) }}>{{ $slot }}</span>
