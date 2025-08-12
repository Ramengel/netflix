<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use League\Csv\Reader;
use League\Csv\Exception;

class ImportUsersFromCSV extends Command
{
    protected $signature = 'import:users /csv/{file}';
    protected $description = 'Import users from a CSV file into the database';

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
                User::updateOrCreate(
                    ['email' => $record['email']],
                    [
                        'user_id' => $record['user_id'],
                        'first_name' => $record['first_name'],
                        'last_name' => $record['last_name'],
                        'age' => is_numeric($record['age']) ? (int) $record['age'] : null,
                        'gender' => in_array($record['gender'], ['Male', 'Female', 'Other']) ? $record['gender'] : null,
                        'country' => $record['country'],
                        'state_province' => $record['state_province'] ?? null,
                        'city' => $record['city'] ?? null,
                        'subscription_plan' => $record['subscription_plan'],
                    ]
                );

                $imported++;
            }

            DB::commit();
            $this->info("Successfully imported $imported users.");

            return 0;
        } catch (Exception $e) {
            DB::rollBack();
            $this->error("Failed to import: " . $e->getMessage());

            return 1;
        }
    }
}
