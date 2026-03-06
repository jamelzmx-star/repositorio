{{-- 
    Componente: Botón de WhatsApp
    Ubicación: resources/views/components/whatsapp-button.blade.php
    
    Uso:
    <x-whatsapp-button 
        :telefono="$cliente->telefono" 
        :nombre="$cliente->nombre"
        mensaje="Hola, soy de JAMELZ Barbería"
        class="btn-sm"
        icono-solo="false" />
--}}

@props([
    'telefono' => '',
    'nombre' => '',
    'mensaje' => 'Hola',
    'class' => '',
    'iconoSolo' => false,
    'target' => '_blank',
    'size' => 'sm' // sm, md, lg
])

@php
    // Limpiar número de teléfono (solo dígitos)
    $telefonoLimpio = preg_replace('/[^0-9]/', '', $telefono);
    
    // Agregar código de país si no lo tiene
    if (!str_starts_with($telefonoLimpio, '52')) {
        $telefonoLimpio = '52' . $telefonoLimpio;
    }
    
    // Construir mensaje personalizado
    $mensajePersonalizado = $mensaje;
    if ($nombre) {
        $mensajePersonalizado = str_replace('{nombre}', $nombre, $mensaje);
    }
    
    // URL de WhatsApp
    $urlWhatsapp = 'https://wa.me/' . $telefonoLimpio;
    if ($mensajePersonalizado) {
        $urlWhatsapp .= '?text=' . urlencode($mensajePersonalizado);
    }
    
    // Tamaño del botón
    $sizeClass = match($size) {
        'lg' => 'btn-lg',
        'md' => '',
        'sm' => 'btn-sm',
        default => 'btn-sm'
    };
@endphp

<a 
    href="{{ $urlWhatsapp }}" 
    target="{{ $target }}"
    {{ $attributes->merge(['class' => 'btn btn-success ' . $sizeClass . ' ' . $class]) }}
    data-bs-toggle="tooltip"
    data-bs-placement="top"
    title="Enviar mensaje de WhatsApp{{ $nombre ? ' a ' . $nombre : '' }}">
    <i class="bi bi-whatsapp"></i>
    @if(!$iconoSolo)
        WhatsApp
    @endif
</a>