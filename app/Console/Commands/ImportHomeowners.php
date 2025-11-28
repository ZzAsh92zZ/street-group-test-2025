<?php

namespace App\Console\Commands;

use App\Imports\Homeowners;
use Illuminate\Console\Command;

class ImportHomeowners extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'app:import-homeowners';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Import homeowners from CSV file';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $this->line('');
        $this->output->title('Importing Data...');
        (new Homeowners())->withOutput($this->output)->import(storage_path('app/private/homeowners.csv'));
        $this->output->info('Complete');
    }
}
