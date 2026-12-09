<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreBookRequest extends FormRequest
{
    protected $redirectRoute = 'books.create';

    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'title' => ['required'],
            'author_id' => ['required', 'exists:authors,id'],
            'category_id' => ['required', 'exists:categories,id'],
            'synopsis' => ['required', 'min:6'],
            'date' => ['required', 'date', 'date_format:Y-m-d'],
            'urlImage' => ['required', 'url'],
        ];
    }
}
