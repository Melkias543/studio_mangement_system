<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreReviewsRequest;
use App\Http\Requests\UpdateReviewsRequest;
use App\Models\Review;
use Illuminate\Http\Request;
use Illuminate\Database\Eloquent\ModelNotFoundException;

class ReviewControllers extends Controller
{
   public function index()
    {
        try {
            $reviews = Review::all();
            if ($reviews->isEmpty()) {
            return response()->json([
                'success' => false,
                'message' => 'No review found'
            ], 404);
        }
            return response()->json([
                'success' => true,
                'data' => $reviews
            ], 200);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to fetch reviews',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    public function store(StoreReviewsRequest $request)
    {
        try {
            $review = Review::create($request->validated());

            return response()->json([
                'success' => true,
                'data' => $review,
                'message' => 'Review created successfully'
            ], 201);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to create review',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    public function show($id)
    {
        try {
            $review = Review::findOrFail($id);

            return response()->json([
                'success' => true,
                'data' => $review
            ], 200);

        } catch (ModelNotFoundException $e) {
            return response()->json([
                'success' => false,
                'message' => 'Review not found'
            ], 404);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to fetch review',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    public function update(UpdateReviewsRequest $request, $id)
    {
        try {
            $review = Review::findOrFail($id);
           if (auth()->id() !== $review->user_id) {
    return response()->json([
        'success' => false,
        'message' => 'Unauthorized to update this review'
    ], 403);
}
             if (!$review) {
            return response()->json([
                'success' => false,
                'message' => 'No review found'
            ], 404);
        }
            $review->update($request->validated());

            return response()->json([
                'success' => true,
                'data' => $review,
                'message' => 'Review updated successfully'
            ], 200);

        } catch (ModelNotFoundException $e) {
            return response()->json([
                'success' => false,
                'message' => 'Review not found'
            ], 404);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to update review',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    public function destroy($id)
    {
        try {
            $review = Review::findOrFail($id);

             if (auth()->id() !== $review->user_id) {
    return response()->json([
        'success' => false,
        'message' => 'Unauthorized to delete this review'
    ], 403);
}

             if (!$review) {
            return response()->json([
                'success' => false,
                'message' => 'No review found'
            ], 404);
        }
            $review->delete();

            return response()->json([
                'success' => true,
                'message' => 'Review deleted successfully'
            ], 200);

        } catch (ModelNotFoundException $e) {
            return response()->json([
                'success' => false,
                'message' => 'Review not found'
            ], 404);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to delete review',
                'error' => $e->getMessage()
            ], 500);
        }
    }
}
