<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Certificado de Matrimonio</title>
    <style>
        body {
            font-family: "DejaVu Sans", sans-serif;
            font-size: 12px;
            margin: 30px;
            font-weight: bold;
        }
        h1 {
            text-align: center;
            font-size: 14pt; /* reducido */
            margin-bottom: 20px;
            margin-top: 130px;
        }
        .center {
            text-align: center;
        }
        .line {
            border-bottom: 1px solid black;
            width: 80%;
            margin: 2px auto;
        }
        .label-small {
            text-align: center;
            font-size: 10px;
            font-weight: bold;
        }
        .section {
            margin: 8px 0;
        }
        .text-right {
            text-align: right;
        }
    </style>
</head>
<body>

    <h1>CERTIFICADO OFICIAL DE MATRIMONIO CRISTIANO CATÓLICO</h1>

    <p><span>IGLESIA PARROQUIAL DE:</span>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
         {{ mb_strtoupper($sacramento->parroquia->nom_par ?? '________', 'UTF-8') }}</p>
    <p><span>El suscrito presbítero:</span> &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
        {{ mb_strtoupper($sacerdoteCertificador->miembro->nom_mie ?? '') }} {{ mb_strtoupper($sacerdoteCertificador->miembro->ape_pat_mie ?? '') }} {{ mb_strtoupper($sacerdoteCertificador->miembro->ape_mat_mie ?? '') }}</p>
    <p><span>De esta Parroquia, CERTIFICA:</span></p>
    <p>Que en el Libro de Matrimonios N° {{ $sacramento->libro->num_lib_lib ?? '___' }} &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
         Página: {{ $sacramento->libro->num_pag_lib ?? '___' }} &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
          Número: {{ $sacramento->libro->num_par_lib ?? '___' }}</p>
    <p>Se halla inscrita la siguiente Partida Matrimonial:</p>
    <p style="margin-bottom: 10px;">
        Fecha de matrimonio: {{ \Carbon\Carbon::parse($sacramento->fecha_sac)->locale('es')->translatedFormat('d \d\e F \d\e Y') }}
    </p>

    <p class="center" style="font-size: 16px; margin-bottom: 1px; margin-top: 4px;">
        {{ mb_strtoupper($esposo->nom_per . ' ' . $esposo->ape_pat_per . ' ' . $esposo->ape_mat_per, 'UTF-8') }}
    </p>

    <div class="line"></div>
    <p class="label-small" style="font-weight: normal; margin-top: 4px;">Apellidos y nombres del esposo</p>

    <p>Bautizado en la parroquia de: &nbsp;{{ $detMat->parroquia_esp ?? '________' }}</p>
    <p>Padre: &nbsp;{{ mb_strtoupper($esposo->nom_pa_per . ' ' . $esposo->ape_pat_pad_per, 'UTF-8') }}</p>
    <p style="margin-bottom: 10px;">Madre: &nbsp;{{ mb_strtoupper($esposo->nom_mad_per . ' ' . $esposo->ape_pat_mad_per, 'UTF-8') }}</p>


    <p class="center" style="font-size: 16px; margin-bottom: 1px; margin-top: 4px;">{{ mb_strtoupper($esposa->nom_per . ' ' . $esposa->ape_pat_per . ' ' . $esposa->ape_mat_per, 'UTF-8') }}</p>
    <div class="line"></div>
    <p class="label-small" style="font-weight: normal; margin-top: 4px;">Apellidos y nombres de la esposa</p>

    <p>Bautizada en la parroquia de: &nbsp;{{ $detMat->parroquia_esp ?? '________' }}</p>
    <p>Padre: &nbsp;{{ mb_strtoupper($esposa->nom_pa_per . ' ' . $esposa->ape_pat_pad_per, 'UTF-8') }}</p>
    <p>Madre: &nbsp;{{ mb_strtoupper($esposa->nom_mad_per . ' ' . $esposa->ape_pat_mad_per, 'UTF-8') }}</p>

    <p>Padrino: &nbsp;{{ mb_strtoupper($padrinoNombrado->nom_com_pad ?? '----------', 'UTF-8') }}</p>
    <p>Madrina: &nbsp;{{ mb_strtoupper($padrinoAcompanante->nom_com_pad ?? '----------', 'UTF-8') }}</p>

    <p>Lugar y fecha de matrimonio civil: &nbsp;{{ $detMat->lug_mat_civ_dma ?? 'SIN DATOS' }}</p>
    <p>Oficialía del registro civil: {{ $esposo->regis_civ_per ?? '-----' }} &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; 
        partida: {{ $esposo->part_civ_per ?? '-----' }} &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; 
        número: {{ $esposo->lib_civ_per ?? '-----' }}</p>

    <p>Certificado por: &nbsp;{{ mb_strtoupper($sacerdoteCelebrante->miembro->nom_mie ?? '') }} {{ mb_strtoupper($sacerdoteCelebrante->miembro->ape_pat_mie ?? '') }} {{ mb_strtoupper($sacerdoteCelebrante->miembro->ape_mat_mie ?? '') }}</p>

    <p>Notas marginales: NINGUNA</p>

    <p class="text-right bold">La Paz, {{ \Carbon\Carbon::now()->locale('es')->translatedFormat('d \d\e F \d\e Y') }}</p>

</body>
</html>
