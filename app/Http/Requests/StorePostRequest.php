<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StorePostRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'title' => 'required|string|max:100',
            'body'  => 'required',
        ];
    }

    public function messages(): array
    {
        return [
            'title.required' => 'Please enter a title for your post.',
            'title.max'      => 'Title cannot exceed 100 characters.',
            'body.required'  => 'Please enter some content for your post.',
        ];
    }
}