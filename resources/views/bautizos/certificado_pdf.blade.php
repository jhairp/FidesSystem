<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Certificado de Bautizo</title>
    <style>
        body {
            font-family: "DejaVu Sans", sans-serif;
            font-size: 14px;
            margin: 30px 40px 50px 10px; /* top right bottom left */
        }
        h1 {
            text-align: center;
            font-family: "DejaVu Sans", sans-serif;
            font-size: 27px;
            font-weight: 700;
            letter-spacing: 1px;
            margin-bottom: 25px;
            margin-top: 130px;
            text-transform: uppercase;
        }
        .bold {
            font-weight: bold;
        }
        .center {
            text-align: center;
        }
        .section {
            margin: 15px 0;
        }
        .underline {
            border-bottom: 1px solid #000;
            width: 80%;             /* Más corta */
            margin: 18px auto 0px;   /* Menos espacio arriba/abajo y centrada */
        }
        .footer-small {
            font-size: 10px;
            text-align: justify;
            line-height: 1;
            margin-top: 20px;
        }
        .text-right {
            text-align: right;
        }
    </style>
</head>
<body>

    <h1>CERTIFICADO OFICIAL DE BAUTISMO</h1>

    <p class="bold"><span>IGLESIA PARROQUIAL DE:</span>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
         {{ mb_strtoupper($sacramento->parroquia->nom_par ?? '', 'UTF-8') }}</p>
    <p><span class="bold">El Suscrito Presbítero:</span> &nbsp;
        {{  mb_strtoupper($sacramento->sacerdoteCertificador->miembro->nom_mie ?? '', 'UTF-8') }} {{  mb_strtoupper($sacramento->sacerdoteCertificador->miembro->ape_pat_mie ?? '', 'UTF-8') }} {{  mb_strtoupper($sacramento->sacerdoteCertificador->miembro->ape_mat_mie ?? '', 'UTF-8') }}</p>

    <p class="section bold">CERTIFICA:</p>

    <p class="bold">
        Que en el libro: <span>{{ $sacramento->libro->num_lib_lib ?? '___' }}</span>&nbsp;&nbsp;&nbsp;&nbsp;
        De Bautismo De Este Archivo Parroquial, Página:
        <span>{{ $sacramento->libro->num_pag_lib ?? '___' }}</span>
    </p>

    <p class="bold">
        Número: <span class="bold">{{ $sacramento->libro->num_par_lib ?? '___' }}</span>&nbsp;&nbsp;
        &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
        Se halla inscrita la partida bautismal de:
    </p>

    <p class="center bold" style="font-size: 16px; margin-top: 30px; margin-bottom: 0;">
        {{ strtoupper($sacramento->persona->nom_per . ' ' . $sacramento->persona->ap_pat_per . ' ' . $sacramento->persona->ap_mat_per) }}
    </p>

    <div class="underline" style="margin-top: 1px;"></div>
    <p class="center" style="font-size: 11px; margin-top: 0;">Apellidos y Nombres</p>

    <p class="bold">Fecha de bautismo: &nbsp;<span class="bold">{{ \Carbon\Carbon::parse($sacramento->fecha_sac)->locale('es')->translatedFormat('d \d\e F \d\e Y') }}</span></p>
    <p class="bold">Lugar de nacimiento: &nbsp;<span class="bold">{{mb_strtoupper( $sacramento->persona->lugar_nac_per ?? '___', 'UTF-8') }}</span></p>
    <p class="bold">Fecha de nacimiento: &nbsp;<span class="bold">{{ \Carbon\Carbon::parse($sacramento->persona->fecha_nac_per)->locale('es')->translatedFormat('d \d\e F \d\e Y') }}</span></p>

    <p class="bold">Padre: &nbsp;<span class="bold">{{ mb_strtoupper(trim($sacramento->persona->nom_pa_per . ' ' . $sacramento->persona->ap_pat_pad_per . ' ' . $sacramento->persona->ap_mat_pad_per) ?: '----------', 'UTF-8') }}</span></p>
    <p class="bold">Madre: &nbsp;<span class="bold">{{ mb_strtoupper(trim($sacramento->persona->nom_mad_per . ' ' . $sacramento->persona->ap_pat_mad_per . ' ' . $sacramento->persona->ap_mat_mad_per) ?: '----------', 'UTF-8') }}</span></p>

    @php
        $padrinoNombrado = $sacramento->padrinos->where('padrino.num_pad', 1)->first()?->padrino;
        $padrinoAcompanante = $sacramento->padrinos->where('padrino.num_pad', 2)->first()?->padrino;
    @endphp

    <p class="bold">Padrino: &nbsp;<span class="bold">{{ mb_strtoupper($padrinoNombrado->nom_com_pad ?? '----------', 'UTF-8') }}</span></p>
    <p class="bold">Madrina: &nbsp;<span class="bold">{{ mb_strtoupper($padrinoAcompanante->nom_com_pad ?? '----------', 'UTF-8') }}</span></p>

    <p class="bold">
        Oficialía del registro civil:
        <span class="bold">{{ $sacramento->persona->regis_civ_per ?? '----------' }}</span>
        &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
        libro:
        <span class="bold">{{ $sacramento->persona->lib_civ_per ?? '----------' }}</span>
        &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
        partida:
        <span class="bold">{{ $sacramento->persona->part_civ_per ?? '----------' }}</span>
    </p>

    <p class="section" class="bold"><span>Certifica:</span> {{mb_strtoupper( $sacramento->sacerdoteCelebrante->miembro->nom_mie ?? '', 'UTF-8') }} {{ mb_strtoupper($sacramento->sacerdoteCertificador->miembro->ape_pat_mie ?? '', 'UTF-8') }} {{ mb_strtoupper($sacramento->sacerdoteCertificador->miembro->ape_mat_mie ?? '', 'UTF-8') }}</p>

    <div class="footer-small">
        Los datos que anteceden son copia fiel y auténtica del original de referencia. El presente
        Certificado Oficial De La Iglesia Católica sólo certifica que la persona citada es su feligrés (C.877).
        Los datos del lugar, fecha de nacimiento y filiación, conforme a la Ley Boliviana desde el año de 1940
        corresponde a la citada Oficial del Registro Civil (código Civil Art. 1526).
    </div>

    <p class="text-right bold">La Paz, {{ \Carbon\Carbon::now()->locale('es')->translatedFormat('d \d\e F \d\e Y') }}</p>

</body>
</html>
