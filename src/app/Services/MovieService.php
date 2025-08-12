<?php

namespace App\Services;

use App\Models\Movie;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

class MovieService
{
    public function getMovies(array $filters): LengthAwarePaginator
    {
        $query = Movie::query();

        $filterable = [
            'content_type',
            'genre_primary',
            'genre_secondary',
            'release_year',
            'rating',
            'language',
            'country_of_origin',
        ];

        foreach ($filterable as $field) {
            if (!empty($filters[$field])) {
                $query->where($field, $filters[$field]);
            }
        }

        if (!empty($filters['sort_by']) && in_array($filters['sort_by'], ['title', 'release_year', 'duration_minutes'])) {
            $direction = $filters['sort_dir'] ?? 'asc';
            $query->orderBy($filters['sort_by'], $direction);
        }

        return $query
            ->with([
                'reviews.user',
                'users',
            ])
            ->paginate($filters['per_page'] ?? 3);
    }


    public function getMovieById(string $id): ?Movie
    {
        return Movie::with([
            'reviews.user',
            'users' => function ($query) use ($id) {
                $query->with(['reviews' => function ($q) use ($id) {
                    $q->where('movie_id', $id);
                }]);
            }
        ])->find($id);
    }
}
