<?php 
namespace App\Http\Controllers;

use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class BackupController extends Controller
{
    public function descargar(): BinaryFileResponse
    {
        $filename = 'backup-' . now()->format('Y-m-d_H-i-s') . '.sql';
        $path = storage_path('app/' . $filename);

        // Comando para crear backup (ajusta los datos según tu config)
        $command = sprintf(
            'pg_dump -U %s -h %s -d %s > %s',
            env('DB_USERNAME'),
            env('DB_HOST'),
            env('DB_DATABASE'),
            $path
        );

        putenv("PGPASSWORD=" . env('DB_PASSWORD'));
        exec($command);

        return response()->download($path)->deleteFileAfterSend();
    }
}
