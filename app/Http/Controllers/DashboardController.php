<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Sacramento;

class DashboardController extends Controller
{
    public function index()
    {
        // Conteo total por tipo
        $bautizos = Sacramento::where('tipo_sac', 'bautizo')->count();
        $comuniones = Sacramento::where('tipo_sac', 'comunion')->count();
        $confirmaciones = Sacramento::where('tipo_sac', 'confirmacion')->count();
        $matrimonios = Sacramento::where('tipo_sac', 'matrimonio')->count();

        // Traducción manual de meses (1 al 12)
        $meses = ['Ene', 'Feb', 'Mar', 'Abr', 'May', 'Jun', 'Jul', 'Ago', 'Sep', 'Oct', 'Nov', 'Dic'];

        // Obtener cantidad de sacramentos por mes (usando EXTRACT para ordenar)
        $bautizosPorMes = Sacramento::selectRaw("EXTRACT(MONTH FROM created_at) as mes, COUNT(*) as cantidad")
            ->where('tipo_sac', 'bautizo')
            ->groupByRaw("mes")
            ->pluck('cantidad', 'mes'); // Ej: [1 => 10, 2 => 15, ...]

        $matrimoniosPorMes = Sacramento::selectRaw("EXTRACT(MONTH FROM created_at) as mes, COUNT(*) as cantidad")
            ->where('tipo_sac', 'matrimonio')
            ->groupByRaw("mes")
            ->pluck('cantidad', 'mes');

        // Llenar datos asegurando todos los meses
        $datosBautizo = [];
        $datosMatrimonio = [];

        for ($i = 1; $i <= 12; $i++) {
            $datosBautizo[] = $bautizosPorMes[$i] ?? 0;
            $datosMatrimonio[] = $matrimoniosPorMes[$i] ?? 0;
        }

        return view('dashboard', compact(
            'bautizos',
            'comuniones',
            'confirmaciones',
            'matrimonios',
            'meses',
            'datosBautizo',
            'datosMatrimonio'
        ));
    }
}
