<?php

namespace App\Console;

use Illuminate\Console\Scheduling\Schedule;
use Illuminate\Foundation\Console\Kernel as ConsoleKernel;
use Illuminate\Support\Facades\DB;

class Kernel extends ConsoleKernel
{
    /**
     * Define los comandos de Artisan.
     */
    protected function commands()
    {
        $this->load(__DIR__.'/Commands');
        require base_path('routes/console.php');
    }

    /**
     * Define la programación de tareas.
     */
    protected function schedule(Schedule $schedule)
    {
        // Leer configuración de respaldos desde la BD
        $config = DB::table('backups_config')->first();

        if ($config) {
            $command = "php artisan backup:run --path={$config->path}";

            switch ($config->frequency) {
                case 'daily':
                    $schedule->exec($command)->dailyAt($config->time);
                    break;

                case 'weekly':
                    // Por defecto, domingo a la hora indicada
                    $schedule->exec($command)->weeklyOn(0, $config->time);
                    break;

                case 'monthly':
                    // Por defecto, día 1 de cada mes a la hora indicada
                    $schedule->exec($command)->monthlyOn(1, $config->time);
                    break;
            }
        }
    }
}
