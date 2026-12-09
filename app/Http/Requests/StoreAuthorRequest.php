<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreAuthorRequest extends FormRequest
{
    protected $redirectRoute = 'authors.create';

    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name' => ['required'],
            'resume' => ['required', 'min:6'],
            'date' => ['required', 'date', 'date_format:Y-m-d'],
            'urlImage' => ['required', 'url'],
        ];
    }
}
