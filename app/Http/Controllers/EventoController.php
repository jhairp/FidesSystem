<?php

namespace App\Http\Controllers;

use App\Models\Evento;
use App\Models\Usuario;
use Illuminate\Http\Request;
use App\Models\ComprobanteEvento;
use App\Models\Parroquia;
use Illuminate\Support\Carbon;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Str;


class EventoController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $eventos = Evento::all();

        $eventosParaCalendario = $eventos->map(function ($e) {
            // Asignar color según el estado
            $color = match($e->estado) {
                'pendiente' => '#ffb900',
                'aprobado'  => '#3788d8', // azul por defecto de FullCalendar
                'rechazado' => 'red',
                default     => 'gray',
            };

            return [
                'title' => $e->tipo_eve. ' - ' . $e->estado,
                'start' => $e->fecha_eve . 'T' . $e->hora_eve,
                'url'   => route('eventos.edit', $e->id),
                'color' => $color,
            ];
        });

        return view('eventos.index', compact('eventos', 'eventosParaCalendario'));
    }

    public function create(Request $request)
    {
        $usuarios = Usuario::all();
        $parroquias = Parroquia::all();
        $fechaPreseleccionada = $request->query('fecha');
        $horaPreseleccionada = $request->query('hora');

        return view('eventos.create', compact('usuarios', 'parroquias', 'fechaPreseleccionada', 'horaPreseleccionada'));
    }

    public function edit(Evento $evento)
    {
        // Si es el dueño del evento o su rol no es 9 (superior)
        $user = auth()->guard()->user();

        // Si es rol 9 (fiel) y NO es el creador → bloquear
        if ($user->id_rol_1 == 9 && $user->id !== $evento->id_usu_3) {
            return redirect()->route('eventos.index')->with('error', 'No puedes ver a detalle este evento.');
        }



        $usuarios = Usuario::all();
        $parroquias = Parroquia::all();
        $horaPreseleccionada = $evento->hora_eve;
        $creador = $evento->usuario;

        return view('eventos.edit', compact('evento', 'usuarios', 'parroquias', 'horaPreseleccionada', 'creador'));
    }
 public function store(Request $request)
{
    $request->validate([
        'tipo_eve' => 'required',
        'fecha_eve' => 'required|date',
        'hora_eve' => [
            'required',
            'date_format:H:i',
            'after_or_equal:06:00',
            'before_or_equal:21:30',
            function ($attribute, $value, $fail) {
                if (explode(':', $value)[1] !== '00') {
                    $fail('La hora debe ser en punto (por ejemplo: 08:00, 09:00).');
                }
            }
        ],
        'estado' => 'required',
        'detalle' => 'nullable',
        'id_usu_3' => 'required|exists:usuarios,id',
        'id_par_3' => 'nullable|exists:parroquias,id',
    ]);

    // Crear el evento
    $evento = Evento::create($request->all());

    // Crear el comprobante
    $comprobante = ComprobanteEvento::create([
        'id_evento' => $evento->id,
        'codigo_comprobante' => 'CMP-' . strtoupper(Str::random(6)),
        'generado_por' => auth()->guard()->id(),
        'monto' => 100.00,
    ]);

    // ✅ Redirige a la vista de comprobante con opción a descargar
    return redirect()->route('eventos.comprobante', $comprobante->id);
}


    public function update(Request $request, Evento $evento)
    {
        $user = auth()->guard()->user();
        $esCreador = $user->id === $evento->id_usu_3;
        $rolSuperior = $user->id_rol_1 !== 9;

        // Bloquear si es fiel (rol 9) y no es el creador
        if (!$esCreador && !$rolSuperior) {
            return redirect()->route('eventos.index')->with('error', 'No tienes permiso para actualizar este evento.');
        }

        // ✅ Si es creador, valida todo
        if ($esCreador) {
            $request->validate([
                'fecha_eve' => 'required|date',
                'hora_eve' => [
                    'required', 'date_format:H:i', 'after_or_equal:06:00', 'before_or_equal:21:30',
                    function ($attribute, $value, $fail) {
                        if (explode(':', $value)[1] !== '00') {
                            $fail('La hora debe ser en punto (por ejemplo: 08:00, 09:00).');
                        }
                    }
                ],
                'detalle' => 'nullable',
                'id_par_3' => 'nullable|exists:parroquias,id',
                'estado' => 'required',
            ]);

            $evento->update($request->only(['fecha_eve', 'hora_eve', 'detalle', 'id_par_3', 'estado']));

        } else {
            // ✅ Si NO es creador, solo puede actualizar el estado
            $request->validate([
                'estado' => 'required|in:pendiente,aprobado,rechazado',
            ]);

            $evento->update([
                'estado' => $request->estado,
            ]);
        }

        return redirect()->route('eventos.index')->with('success', 'Evento actualizado correctamente');
    }

    public function reporte(Request $request)
    {
        $query = Evento::query();

        if ($request->filled('fecha_inicio') && $request->filled('fecha_fin')) {
            $query->whereBetween('fecha_eve', [$request->fecha_inicio, $request->fecha_fin]);
        }

        if ($request->filled('solo_hoy')) {
            $query->whereDate('fecha_eve', \Carbon\Carbon::today());
        }

        if ($request->filled('tipo_eve')) {
            $query->where('tipo_eve', $request->tipo_eve);
        }

        if ($request->filled('estado')) {
            $query->where('estado', $request->estado);
        }
        if ($request->filled('codigo')) {
            $query->whereHas('comprobante', function ($q) use ($request) {
                $q->where('codigo_comprobante', 'ILIKE', '%' . $request->codigo . '%');
            });
        }


        $eventos = $query->with(['usuario', 'comprobante'])->orderBy('fecha_eve', 'desc')->get();
        $tipos = Evento::select('tipo_eve')->distinct()->pluck('tipo_eve');
        $estados = ['pendiente', 'aprobado', 'rechazado'];

        // Si es AJAX, devolver solo HTML parcial
        if ($request->ajax()) {
            return response()->view('eventos.reporte', compact('eventos', 'tipos', 'estados'));
        }

        return view('eventos.reporte', compact('eventos', 'tipos', 'estados'));
    }

public function reportePDF(Request $request)
{
    $ids = $request->input('ids', []);

    $eventos = Evento::with(['usuario', 'parroquia'])
        ->whereIn('id', $ids)
        ->orderBy('fecha_eve', 'desc')
        ->get();

    return Pdf::loadView('eventos.reporte_pdf', compact('eventos'))
        ->setPaper('letter', 'landscape')
        ->download('reporte_eventos.pdf');
}
    public function exportarPDF(Request $request)
    {
        $query = Evento::query();

        if ($request->filled('fecha_inicio') && $request->filled('fecha_fin')) {
            $query->whereBetween('fecha_eve', [$request->fecha_inicio, $request->fecha_fin]);
        }

        if ($request->filled('solo_hoy')) {
            $query->whereDate('fecha_eve', \Carbon\Carbon::today());
        }

        if ($request->filled('tipo_eve')) {
            $query->where('tipo_eve', $request->tipo_eve);
        }

        if ($request->filled('estado')) {
            $query->where('estado', $request->estado);
        }

        $eventos = $query->with(['usuario.miembro', 'parroquia', 'comprobante'])->orderBy('fecha_eve', 'desc')->get();

        $pdf = Pdf::loadView('eventos.reporte_pdf', compact('eventos'));
        return $pdf->stream('reporte_eventos.pdf');
    }
public function verComprobante($id)
{
    $comprobante = ComprobanteEvento::with('evento')->findOrFail($id);
    return view('eventos.comprobante_vista', compact('comprobante'));
}
}
