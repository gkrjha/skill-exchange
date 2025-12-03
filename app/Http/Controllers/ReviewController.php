<?php

namespace App\Http\Controllers;

use App\Models\Review;
use App\Models\Exchange;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ReviewController extends Controller
{
    public function create($exchangeId)
    {
        $exchange = Exchange::with(['requester', 'provider'])->findOrFail($exchangeId);
        $user = Auth::user();
        
        if (!$exchange->canReview($user)) {
            abort(403);
        }
        
        $reviewedUser = $exchange->getOtherParty($user);
        
        return view('reviews.create', compact('exchange', 'reviewedUser'));
    }

    public function store(Request $request, $exchangeId)
    {
        $exchange = Exchange::findOrFail($exchangeId);
        $user = Auth::user();
        
        if (!$exchange->canReview($user)) {
            abort(403);
        }
        
        $reviewedUser = $exchange->getOtherParty($user);
        
        $request->validate([
            'rating' => 'required|integer|between:1,5',
            'comment' => 'required|string|max:1000',
            'is_anonymous' => 'boolean'
        ]);
        
        Review::create([
            'exchange_id' => $exchange->id,
            'reviewer_id' => $user->id,
            'reviewed_id' => $reviewedUser->id,
            'rating' => $request->rating,
            'comment' => $request->comment,
            'is_anonymous' => $request->is_anonymous ?? false
        ]);
        
        return redirect('/exchanges/' . $exchange->id)->with('success', 'Review submitted successfully!');
    }
}