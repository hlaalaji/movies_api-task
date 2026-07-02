<?php

namespace App\Services;

use App\Models\Rating;

class RatingService
{
    public function store(array $data)
    {
        // منع تكرار التقييم لنفس الفيلم من نفس المستخدم
        $exists = Rating::where('user_id', auth()->id())
            ->where('movie_id', $data['movie_id'])
            ->first();

        if ($exists) {
            throw new \Exception('You already rated this movie');
        }

        return Rating::create([
            'user_id' => auth()->id(),
            'movie_id' => $data['movie_id'],
            'rating' => $data['rating'],
            'comment' => $data['comment'] ?? null,
        ]);
    }

    public function getByMovie($movie_id)
    {
        return Rating::where('movie_id', $movie_id)->get();
    }

    public function update($id, array $data)
    {
        $rating = Rating::findOrFail($id);

        // حماية: فقط صاحب التقييم
        if ($rating->user_id !== auth()->id()) {
            throw new \Exception('Unauthorized');
        }

        $rating->update([
            'rating' => $data['rating'] ?? $rating->rating,
            'comment' => $data['comment'] ?? $rating->comment,
        ]);

        return $rating;
    }

    public function delete($id)
    {
        $rating = Rating::findOrFail($id);

        // حماية: فقط صاحب التقييم
        if ($rating->user_id !== auth()->id()) {
            throw new \Exception('Unauthorized');
        }

        $rating->delete();
    }
}