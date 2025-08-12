<?php


namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ReviewRequest extends FormRequest
{
    public function authorize()
    {
        return true;
    }

    public function rules()
    {
        return [
            'review_id' => 'required|string|unique:reviews,review_id,' . $this->route('review'),
            'user_id' => 'required|exists:users,id',
            'movie_id' => 'required|exists:movies,id',
            'rating' => 'required|integer|min:1|max:10',
            'review_date' => 'required|date',
            'device_type' => 'nullable|string|max:255',
            'is_verified_watch' => 'boolean',
            'helpful_votes' => 'integer|min:0',
            'total_votes' => 'integer|min:0',
            'review_text' => 'nullable|string',
        ];
    }
}
