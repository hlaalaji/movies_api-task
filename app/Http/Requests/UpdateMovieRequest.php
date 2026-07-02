<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class UpdateMovieRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [

            'movie_title'=>'required|max:255|string',
            'director'=>'required|max:255|string',
            'movie_type'=>'required|max:255|string',
            'release_year'=>'required|min:1900|max:2100|integer',
            'description'=>'required|max:255|string',
            
        ];
    }
    
    }

