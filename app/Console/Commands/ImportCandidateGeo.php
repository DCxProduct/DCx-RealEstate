<?php

namespace App\Console\Commands;

use App\Services\CandidateGeoImporter;
use App\Services\GeoLocationDirectory;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use RuntimeException;

class ImportCandidateGeo extends Command
{
    protected $signature = 'geo:import-candidate {file : Candidate geographic JSON export} {--apply : Apply after validation; otherwise preview only}';
    protected $description = 'Merge Candidate geographic names and missing locations into the existing tables without changing listing references.';

    public function handle(CandidateGeoImporter $importer): int
    {
        $file = $this->argument('file');
        if (!is_file($file)) throw new RuntimeException('Candidate geographic export was not found.');
        $payload = json_decode(file_get_contents($file), true, flags: JSON_THROW_ON_ERROR);
        $rows = $payload['locations'] ?? [];
        if (!$rows) throw new RuntimeException('Candidate geographic export is empty.');
        $importer->import($rows); // Validate the full hierarchy and mapping before writing anything.

        if ($this->option('apply')) {
            $backup = [];
            foreach (GeoLocationDirectory::LEVELS as $level) $backup[$level['table']] = DB::table($level['table'])->orderBy('id')->get()->all();
            $directory = storage_path('app/private/geo-imports');
            if (!is_dir($directory)) mkdir($directory, 0700, true);
            $path = $directory.'/before-'.gmdate('Ymd-His').'-'.bin2hex(random_bytes(3)).'.json';
            if (file_put_contents($path, json_encode($backup, JSON_UNESCAPED_UNICODE | JSON_THROW_ON_ERROR)) === false) throw new RuntimeException('Could not save the geographic rollback copy.');
            chmod($path, 0600);
            $this->line('Geographic rollback copy saved privately.');
        }

        $report = $importer->import($rows, (bool) $this->option('apply'));
        $report['source'] = $payload['source'] ?? 'Candidate';
        $report['sha256'] = hash_file('sha256', $file);
        $this->line(json_encode($report, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));
        return self::SUCCESS;
    }
}
