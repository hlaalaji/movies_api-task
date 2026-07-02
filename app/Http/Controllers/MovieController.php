<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreMovieReequest;
use App\Http\Requests\UpdateMovieRequest;
use App\Http\Resources\MovieResource;
use App\Services\MovieService;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Http\Request;

class MovieController extends Controller
{
    protected $movieService;

    public function __construct(MovieService $movieService)
    {
        $this->movieService = $movieService;
    }

    //  INDEX (Pagination + Filtering + Sorting)
    public function index(Request $request)
    {
        try {

            $movies = $this->movieService->getAll($request->query());

            return response()->json([
                'success' => true,
                'data' => MovieResource::collection($movies),
                'meta' => [
                    'current_page' => $movies->currentPage(),
                    'last_page' => $movies->lastPage(),
                    'per_page' => $movies->perPage(),
                    'total' => $movies->total(),
                ]
            ], 200);

        } catch (\Exception $e) {

            return response()->json([
                'success' => false,
                'message' => 'Server error'
            ], 500);
        }
    }

    //  STORE
    public function store(StoreMovieReequest $request)
    {
        try {

            $movie = $this->movieService->store($request->validated());

            return response()->json([
                'success' => true,
                'message' => 'Movie created successfully',
                'data' => new MovieResource($movie)
            ], 201);

        } catch (\Exception $e) {

            if ($e->getMessage() == 'Movie already exists') {
                return response()->json([
                    'success' => false,
                    'message' => $e->getMessage()
                ], 409);
            }
        
            return response()->json([
                'success' => false,
                'message' => 'Server error'
            ], 500);
        

            
        }
    }

    //  SHOW
    public function show($id)
    {
        try {

            $movie = $this->movieService->getById($id);

            return response()->json([
                'success' => true,
                'data' => new MovieResource($movie)
            ], 200);

        } catch (ModelNotFoundException $e) {

            return response()->json([
                'success' => false,
                'message' => 'Movie not found'
            ], 404);

        } catch (\Exception $e) {

            return response()->json([
                'success' => false,
                'message' => 'Server error'
            ], 500);
        }
    }

    // UPDATE
    public function update(UpdateMovieRequest $request, $id)
    {
        try {

            $movie = $this->movieService->update($id, $request->validated());

            return response()->json([
                'success' => true,
                'message' => 'Movie updated successfully',
                'data' => new MovieResource($movie)
            ], 200);

        } catch (ModelNotFoundException $e) {

            return response()->json([
                'success' => false,
                'message' => 'Movie not found'
            ], 404);

        } catch (\Exception $e) {

            return response()->json([
                'success' => false,
                'message' => 'Server error'
            ], 500);
        }
    }

    // DELETE
    public function destroy($id)
    {
        try {

            $this->movieService->delete($id);

            return response()->json([
                'success' => true,
                'message' => 'Movie deleted successfully'
            ], 200);

        } catch (ModelNotFoundException $e) {

            return response()->json([
                'success' => false,
                'message' => 'Movie not found'
            ], 404);

        } catch (\Exception $e) {

            return response()->json([
                'success' => false,
                'message' => 'Server error'
            ], 500);
        }
    }
}