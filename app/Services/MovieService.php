<?php

namespace App\Services;

use App\Models\Movie;

class MovieService
{
    public function getAll(array $filters)
    {
        $query = Movie::query();

        // Filtering
        if (!empty($filters['director'])) {
            $query->where('director', $filters['director']);
        }

        if (!empty($filters['movie_type'])) {
            $query->where('movie_type', $filters['movie_type']);
        }

        // Sorting
        $sortBy = $filters['sort_by'] ?? 'release_year';
        $order = strtolower($filters['order'] ?? 'asc');

        $allowedSort = ['release_year'];
        $allowedOrder = ['asc', 'desc'];

        if (in_array($sortBy, $allowedSort) && in_array($order, $allowedOrder)) {
            $query->orderBy($sortBy, $order);
        }

        // Pagination
        $perPage = $filters['per_page'] ?? 10;

        return $query->paginate($perPage);
    }

    public function store(array $data)
    { $exists = Movie::where('movie_title', $data['movie_title'])
        ->where('director', $data['director'])
        ->where('release_year', $data['release_year'])
        ->first();

    if ($exists) {
        throw new \Exception('Movie already exists');
    }
        return Movie::create($data);
    }

    public function getById($id)
    {
        return Movie::findOrFail($id);
    }

    public function update($id, array $data)
    {
        $movie = Movie::findOrFail($id);

        $movie->update($data);

        return $movie;
    }

    public function delete($id)
    {
        $movie = Movie::findOrFail($id);

        $movie->delete();
    }
}