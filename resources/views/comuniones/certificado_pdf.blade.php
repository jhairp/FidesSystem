<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Certificado de Primera Comunión</title>
    <style>
        body {
            font-family: "DejaVu Sans", sans-serif;
            font-size: 14px;
            margin: 50px 20px 30px;
            line-height: 0.5;
        }
        .center { text-align: center; }
        .bold { font-weight: bold; }
        .line { display: inline-block; border-bottom: 1px solid black; min-width: 80px; padding: 0 5px; }
        .wide-line { min-width: 250px; }
        .top-line { border-top: 1px solid black; margin-top: 20px; }
        .label { font-size: 12px; text-align: left; padding-left: 40px; }
        .section-space { margin-top: 20px; }

        .line {
            display: inline-block;
            border-bottom: 1px solid black;
            min-width: 60px;
            padding: 0 5px;
            text-align: center;
        }
        .normal {
            font-weight: normal;
            font-style: italic;
        }
        .bold {
            font-weight: bold;
        }
        .section-space {
            margin-top: 20px;
        }
        .full-line {
            border-bottom: 1px solid black;
            width: 100%;
            margin: 5px 0 20px 0; /* espacio arriba y abajo */
        }
    </style>
</head>
<body>

    <div class="center">
        <p class="bold" style="font-size: 16px;">ARQUIDIÓCESIS DE NUESTRA SEÑORA DE LA PAZ - BOLIVIA</p>
        <div class="center" style="margin-bottom: 0px; font-weight">
            Fr. {{ strtoupper($sacramento->sacerdoteCertificador->miembro->nom_mie ?? '') }}
            {{ strtoupper($sacramento->sacerdoteCertificador->miembro->ape_pat_mie ?? '') }}
            {{ strtoupper($sacramento->sacerdoteCertificador->miembro->ape_mat_mie ?? '') }}
        </div>

        <hr style="border: 0; border-top: 1px solid black; margin: 2px 0 20px 0;">
    </div>

    <p class="bold section-space">
        CERTIFICA:
        <span class="normal">
            Que en el libro <span class="line">{{ $sacramento->libro->num_lib_lib ?? '' }}</span> de Primera Comunion, perteneciente a  <span class="line">LA PARROQUIA </span>
        </span>
    </p>
    <p class="section-space">
        <span class="line wide-line">{{ mb_strtoupper($sacramento->parroquia->nom_par ?? '', 'UTF-8') }}</span>, 
    página <span class="line">{{ $sacramento->libro->num_pag_lib ?? '' }}</span> Nº 
    <span class="line">{{ $sacramento->libro->num_par_lib ?? '' }}</span> 
    de este archivo </p>
    <p class="section-space">arzobispal se encuentra la siguiente partida:
</p>

    <div class="center section-space" style="font-size: 15px; font-weight">
        {{ strtoupper($sacramento->persona->nom_per . ' ' . $sacramento->persona->ap_pat_per . ' ' . $sacramento->persona->ap_mat_per) }}
    </div>

    <hr style="border: 0; border-top: 1px solid black; margin: 2px 0 20px 0;">

    <p>
  hijo de 
  <span class="line wide-line">
    {{ strtoupper(trim(($sacramento->persona->nom_pa_per ?? '') . ' ' . ($sacramento->persona->ap_pat_pad_per ?? '') . ' ' . ($sacramento->persona->ap_mat_pad_per ?? ''))) }}
  </span>
  y de 
  <span class="line wide-line">
    {{ strtoupper(trim(($sacramento->persona->nom_mad_per ?? '') . ' ' . ($sacramento->persona->ap_pat_mad_per ?? '') . ' ' . ($sacramento->persona->ap_mat_mad_per ?? ''))) }}
  </span>
</p>

    @php
        $padrino1 = $sacramento->padrinos->where('padrino.num_pad', 1)->first()?->padrino;
        $padrino2 = $sacramento->padrinos->where('padrino.num_pad', 2)->first()?->padrino;
        $fecha = \Carbon\Carbon::parse($sacramento->fecha_sac);
    @endphp

    <p>
        fue confirmado por <span class="line wide-line">
            {{ strtoupper($sacramento->sacerdoteCelebrante->miembro->nom_mie ?? '') }}
            {{ strtoupper($sacramento->sacerdoteCelebrante->miembro->ape_pat_mie ?? '') }}
            {{ strtoupper($sacramento->sacerdoteCelebrante->miembro->ape_mat_mie ?? '') }}</span> 
        el <span class="line">{{ $fecha->day }}</span> de 
        <span class="line">{{ strtoupper($fecha->locale('es')->monthName) }}</span> de 
        <span class="line">{{ $fecha->year }}</span>
    </p>

    @php
        $padrinoNombrado = $sacramento->padrinos->where('padrino.num_pad', 1)->first()?->padrino;
    @endphp

    <p>
        Padrinos <span class="line wide-line">{{ strtoupper($padrino1->nom_com_pad ?? '') }}</span> 
        y <span class="line wide-line">{{ strtoupper($padrino2->nom_com_pad ?? '') }}</span>
    </p>

    <div class="section-space">
        <span >Certifico</span>
        <span class="line wide-line">
            {{ strtoupper($sacramento->sacerdoteCelebrante->miembro->nom_mie ?? '') }}
            {{ strtoupper($sacramento->sacerdoteCelebrante->miembro->ape_pat_mie ?? '') }}
            {{ strtoupper($sacramento->sacerdoteCelebrante->miembro->ape_mat_mie ?? '') }}
        </span>
    </div>

    <div style="text-align: right; margin-top: 40px;">
        La Paz, <span class="line">{{ now()->format('d') }}</span> de 
        <span class="line">{{ strtoupper(now()->locale('es')->monthName) }}</span> de 
        <span class="line">{{ now()->format('Y') }}</span>
    </div>
</body>
</html>
