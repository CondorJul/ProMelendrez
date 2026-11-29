<?php

namespace App\Console\Commands;

use App\Services\TicketMigrationService;
use Illuminate\Console\Command;

class MigrateTicketsCommand extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'tickets:migrate {hqId=1}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Migra automáticamente los tickets';

    /**
     * Execute the console command.
     *
     * @return int
     */
  

    public function handle(): int
    {
        $hqId = (int) $this->argument('hqId');

        try {
            $service = app(TicketMigrationService::class);

            $result = $service->migrate($hqId, false);

         
            $this->info('Migración de tickets ejecutada correctamente.'. json_encode($result));

            return Command::SUCCESS;

        } catch (\Throwable $e) {

            $this->error($e->getMessage());

            return Command::FAILURE;
        }
    }
}
