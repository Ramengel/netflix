<?php

namespace App\Http\Controllers\Api\ReviewController;

use App\Http\Controllers\Api\ApiController;
use App\Http\Requests\ReviewRequest;
use App\Http\Resources\ReviewResource;
use App\Services\ReviewService;
use Illuminate\Http\Request;

class ReviewController extends ApiController
{
    protected ReviewService $reviewService;

    public function __construct(ReviewService $reviewService)
    {
        $this->reviewService = $reviewService;
    }

    public function index(Request $request)
    {
        $reviews = $this->reviewService->listReviews($request->query());
        return ReviewResource::collection($reviews);
    }

    public function show($id)
    {
        $review = $this->reviewService->getReviewById($id);
        return new ReviewResource($review);
    }

    public function store(ReviewRequest $request)
    {
        $review = $this->reviewService->createReview($request->validated());
        return new ReviewResource($review);
    }

    public function update(ReviewRequest $request, $id)
    {
        $review = $this->reviewService->updateReview($id, $request->validated());
        return new ReviewResource($review);
    }

    public function destroy($id)
    {
        $this->reviewService->deleteReview($id);
        return response()->json(null, 204);
    }
}
