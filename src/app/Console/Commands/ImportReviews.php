<?php

namespace App\Console\Commands;

use App\Models\Movie;
use App\Models\User;
use Illuminate\Console\Command;
use App\Models\Review;
use Illuminate\Support\Facades\DB;
use League\Csv\Reader;

class ImportReviews extends Command
{
    protected $signature = 'import:reviews {file}';
    protected $description = 'Import reviews from CSV file';

    public function handle()
    {
        $filePath = $this->argument('file');

        if (!file_exists($filePath) || !is_readable($filePath)) {
            $this->error("File not found or not readable: $filePath");
            return 1;
        }

        $csv = Reader::createFromPath($filePath, 'r');
        $csv->setHeaderOffset(0);

        $records = $csv->getRecords();


        DB::beginTransaction();

        try {
            foreach ($records as $reviewData) {
                $userExists = User::where('user_id', $reviewData['user_id'])->exists();
                $movieExists = Movie::where('movie_id', $reviewData['movie_id'])->exists();

                if (!$userExists || !$movieExists) {
                    // optionally log skipped row
                    continue;
                }


                Review::updateOrCreate(
                    ['review_id' => $reviewData['review_id']],
                    [
                        'user_id' => $reviewData['user_id'],

                        'movie_id' => $reviewData['movie_id'],
                        'rating' => (int)$reviewData['rating'],
                        'review_date' => $reviewData['review_date'],
                        'device_type' => $reviewData['device_type'] ?? null,
                        'is_verified_watch' => filter_var($reviewData['is_verified_watch'], FILTER_VALIDATE_BOOLEAN),
                        'review_text' => $reviewData['review_text'] ?? null,
                        'helpful_votes'     => is_numeric(trim($reviewData['helpful_votes'])) ? (int)$reviewData['helpful_votes'] : 0,
                        'total_votes'       => is_numeric(trim($reviewData['total_votes'])) ? (int)$reviewData['total_votes'] : 0,
                    ]
                );
            }
            DB::commit();
            $this->info('Reviews imported successfully.');
        } catch (\Exception $e) {
            DB::rollBack();
            $this->error('Failed to import reviews: ' . $e->getMessage());
            return 1;
        }

        return 0;
    }
}
