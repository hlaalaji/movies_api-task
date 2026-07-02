<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreRatingRequest;
use App\Http\Requests\UpdateRatingRequest;
use App\Http\Resources\RatingResource;
use App\Services\RatingService;
use Illuminate\Database\Eloquent\ModelNotFoundException;

class RatingController extends Controller
{
    protected $ratingService;

    public function __construct(RatingService $ratingService)
    {
        $this->ratingService = $ratingService;
    }

    // ⭐️ CREATE RATING
    public function store(StoreRatingRequest $request)
    {
        try {

            $rating = $this->ratingService->store($request->validated());

            return response()->json([
                'success' => true,
                'message' => 'Rating created successfully',
                'data' => new RatingResource($rating)
            ], 201);

        } catch (\Exception $e) {

            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ], 400);
        }
    }

    // ⭐️ GET RATINGS BY MOVIE
    public function getByMovie($movie_id)
    {
        try {

            $ratings = $this->ratingService->getByMovie($movie_id);

            return response()->json([
                'success' => true,
                'data' => RatingResource::collection($ratings)
            ], 200);

        } catch (\Exception $e) {

            return response()->json([
                'success' => false,
                'message' => 'Server error'
            ], 500);
        }
    }

    // ⭐️ UPDATE RATING
    public function update(UpdateRatingRequest $request, $id)
    {
        try {

            $rating = $this->ratingService->update($id, $request->validated());

            return response()->json([
                'success' => true,
                'message' => 'Rating updated successfully',
                'data' => new RatingResource($rating)
            ], 200);

        } catch (ModelNotFoundException $e) {

            return response()->json([
                'success' => false,
                'message' => 'Rating not found'
            ], 404);

        } catch (\Exception $e) {

            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ], 403);
        }
    }

    // 🗑 DELETE RATING
    public function destroy($id)
    {
        try {

            $this->ratingService->delete($id);

            return response()->json([
                'success' => true,
                'message' => 'Rating deleted successfully'
            ], 200);

        } catch (ModelNotFoundException $e) {

            return response()->json([
                'success' => false,
                'message' => 'Rating not found'
            ], 404);

        } catch (\Exception $e) {

            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ], 403);
        }
    }
}