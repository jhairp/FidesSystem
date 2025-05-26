<div class="title d-flex justify-content-between align-items-center mb-3">
    <div class="left">
        <h6 class="text-medium mb-0">{{ $titulo }}</h6>
    </div>
    <div class="d-flex gap-2">
        {{ $slot }}

        @if($ruta && $textoBoton)
            <a href="{{ $ruta }}" class="btn btn-primary btn-icon-center" title="{{ $textoBoton }}">
                <i class="lni lni-plus"></i>
            </a>
        @endif
    </div>
</div>
