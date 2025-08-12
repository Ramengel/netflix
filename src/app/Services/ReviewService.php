<?php

namespace App\Services;

use App\Models\Review;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

class ReviewService
{
    public function listReviews(array $filters): LengthAwarePaginator
    {
        $query = Review::query();

        if (isset($filters['user_id'])) {
            $query->where('user_id', $filters['user_id']);
        }

        if (isset($filters['movie_id'])) {
            $query->where('movie_id', $filters['movie_id']);
        }

        if (isset($filters['rating'])) {
            $query->where('rating', $filters['rating']);
        }

        return $query->with(['user', 'movie'])->paginate(10);
    }

    public function getReviewById(string $id): Review
    {
        return Review::with(['user', 'movie'])->findOrFail($id);
    }

    public function createReview(array $data): Review
    {
        return Review::create($data);
    }

    public function updateReview(string $id, array $data): Review
    {
        $review = $this->getReviewById($id);
        $review->update($data);
        return $review;
    }

    public function deleteReview(string $id): void
    {
        $review = $this->getReviewById($id);
        $review->delete();
    }
}
