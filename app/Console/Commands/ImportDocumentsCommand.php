<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Imports\DocumentsImport;
use Maatwebsite\Excel\Facades\Excel;

class ImportDocumentsCommand extends Command
{
    protected $signature = 'import:documents {file}';
    protected $description = 'Importer les documents depuis Excel';

    public function handle()
    {
        $file = $this->argument('file');
        
        Excel::import(new DocumentsImport, $file);
        
        $this->info('Importation terminée avec succès!');
    }
}