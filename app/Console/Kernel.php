<?php

namespace App\Console;

use Illuminate\Console\Scheduling\Schedule;
use Illuminate\Foundation\Console\Kernel as ConsoleKernel;

class Kernel extends ConsoleKernel
{
    /**
        * Los comandos Artisan proporcionados por la aplicación.
        *
        * @var array
     */
    protected $commands = [];

    /**
     * Define el calendario de ejecución de comandos de la aplicación.
     */
    protected function schedule(Schedule $schedule): void
    {
        // $schedule->command('inspire')->hourly();
    }

    /**
     * Registrar los comandos de la aplicación.
     */
    protected function commands(): void
    {
        require base_path('routes/console.php');
    }
}
