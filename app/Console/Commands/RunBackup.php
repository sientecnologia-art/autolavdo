<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;

class RunBackup extends Command
{
    // Nombre del comando que se usará en Artisan
    protected $signature = 'backup:run {--path=}';
    protected $description = 'Ejecuta el respaldo de la base de datos MySQL';

    public function handle()
    {
        $path = $this->option('path') ?? storage_path('backups');

        // Crear carpeta si no existe
        if (!is_dir($path)) {
            mkdir($path, 0755, true);
        }

        // Nombre del archivo con fecha
        $filename = $path . '/backup_' . date('Y_m_d_His') . '.sql';

        // Datos de conexión desde .env
        $dbHost = env('DB_HOST', '127.0.0.1');
        $dbPort = env('DB_PORT', '3306');
        $dbName = env('DB_DATABASE', 'autolavado');
        $dbUser = env('DB_USERNAME', 'root');
        $dbPass = env('DB_PASSWORD', '');

        // Comando mysqldump
        $command = "mysqldump --user={$dbUser} --password={$dbPass} --host={$dbHost} --port={$dbPort} {$dbName} > {$filename}";

        // Ejecutar respaldo
        system($command, $result);

        if ($result === 0) {
            $this->info("Respaldo generado correctamente en: {$filename}");
        } else {
            $this->error("Error al generar el respaldo.");
        }

        return Command::SUCCESS;
    }
}
