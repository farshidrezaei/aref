<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UserIndexRequest extends FormRequest
{
    public function rules()
    {
        return [
            "per_page" => ["nullable", "integer", "min:1", "max:30"],
            "page" => ["nullable", "integer", "min:1"],
            "search" => ['nullable', 'string'],
            "birth_date_from" => ['nullable', 'date', 'before_or_equal:birth_date_to' ,'date_format:Y-m-d'],
            "birth_date_to" => ['nullable', 'date', 'after_or_equal:birth_date_from' ,'date_format:Y-m-d'],
        ];
    }

    public function authorize()
    {
        return true;
    }
}
