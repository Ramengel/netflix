<?php

namespace App\Http\Controllers\Api\MovieController;

use App\Http\Controllers\Controller;
use App\Http\Requests\MovieRequests\MovieFilterRequest;
use App\Http\Resources\MovieResource;
use App\Services\MovieService;
use Illuminate\Database\Eloquent\ModelNotFoundException;

class MovieController extends Controller
{
    protected MovieService $movieService;

    public function __construct(MovieService $movieService)
    {
        $this->movieService = $movieService;
    }

    public function index(MovieFilterRequest $request)
    {
        $movies = $this->movieService->getMovies($request->validated());
        return MovieResource::collection($movies);
    }

    public function show($id)
    {
        try {
            $movie = $this->movieService->getMovieById($id);
        } catch (ModelNotFoundException $e) {
            return response()->json(['message' => 'Movie not found'], 404);
        }

        return new MovieResource($movie);
    }
}
