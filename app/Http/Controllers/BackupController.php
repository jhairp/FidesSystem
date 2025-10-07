<?php

namespace App\Http\Controllers;

use Illuminate\Http\Response;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class BackupController extends Controller
{
    public function descargar()
    {
        // Carpeta donde se guardarán los backups
        $backupDir = base_path('backup');

        if (!is_dir($backupDir)) {
            mkdir($backupDir, 0777, true);
        }

        // Nombre del archivo con extensión .backup
        $filename = 'backup-' . now()->format('Y-m-d_H-i-s') . '.backup';
        $path = $backupDir . '/' . $filename;

        // Ruta del ejecutable (ajústala según tu instalación)
        $pgDumpPath = 'C:\Program Files\PostgreSQL\17\bin\pg_dump.exe';

        // Comando para generar el backup en formato .backup (custom)
        $command = sprintf(
            '"%s" -U %s -h %s -F c -b -v -f "%s" %s',
            $pgDumpPath,
            env('DB_USERNAME'),
            env('DB_HOST'),
            $path,
            env('DB_DATABASE')
        );

        putenv("PGPASSWORD=" . env('DB_PASSWORD'));

        // Ejecutar y capturar salida para diagnóstico
        exec($command . ' 2>&1', $output, $resultCode);

        if ($resultCode !== 0 || !file_exists($path)) {
            return response()->json([
                'error' => 'Error al generar el backup.',
                'detalle' => $output,
                'cmd' => $command,
            ], 500);
        }

        // Descargar el .backup (queda también guardado en /backup)
        return response()->download($path);
    }
}
