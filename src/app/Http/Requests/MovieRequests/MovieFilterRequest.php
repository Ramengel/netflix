<?php

namespace App\Http\Requests\MovieRequests;

use Illuminate\Foundation\Http\FormRequest;

class MovieFilterRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'content_type'      => 'nullable|string|max:255',
            'genre_primary'     => 'nullable|string|max:255',
            'genre_secondary'   => 'nullable|string|max:255',
            'release_year'      => 'nullable|integer|min:1900|max:2100',
            'rating'            => 'nullable|string|max:50',
            'language'          => 'nullable|string|max:255',
            'country_of_origin' => 'nullable|string|max:255',
            'sort_by'           => 'nullable|in:title,release_year,duration_minutes',
            'sort_dir'          => 'nullable|in:asc,desc',
            'per_page'          => 'nullable|integer|min:1|max:100',
        ];
    }
}
