<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Movie;
use Illuminate\Support\Facades\DB;
use League\Csv\Reader;
use League\Csv\Exception;

class ImportMoviesFromCSV extends Command
{
    protected $signature = 'import:movies {file}';
    protected $description = 'Import movies from a CSV file into the database';

    public function handle()
    {
        $filePath = $this->argument('file');

        if (!file_exists($filePath)) {
            $this->error("File not found at path: $filePath");
            return 1;
        }

        try {
            $csv = Reader::createFromPath($filePath, 'r');
            $csv->setHeaderOffset(0);

            $records = $csv->getRecords();

            DB::beginTransaction();
            $imported = 0;

            foreach ($records as $record) {
                Movie::updateOrCreate(
                    ['movie_id' => $record['movie_id']],
                    [
                        'title' => $record['title'],
                        'content_type' => $record['content_type'] ?? null,
                        'genre_primary' => $record['genre_primary'] ?? null,
                        'genre_secondary' => $record['genre_secondary'] ?? null,
                        'release_year' => $record['release_year'] ?? null,
                        'duration_minutes' => $record['duration_minutes'] ?? null,
                        'rating' => $record['rating'] ?? null,
                        'language' => $record['language'] ?? null,
                        'country_of_origin' => $record['country_of_origin'] ?? null,
                    ]
                );

                $imported++;
            }

            DB::commit();
            $this->info("Successfully imported $imported movies.");

            return 0;
        } catch (Exception $e) {
            DB::rollBack();
            $this->error("Failed to import: " . $e->getMessage());
            return 1;
        }
    }
}
