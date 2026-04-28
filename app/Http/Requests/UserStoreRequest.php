<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rules\Password;

class UserStoreRequest extends FormRequest
{
    public function rules()
    {
        return [
            'name' => ['required', 'string','min:3', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users'],
            'password' => [Password::min(8)->numbers()->mixedCase()->symbols()],
            'birthday' => ['required', 'date','date_format:Y-m-d'],
        ];
    }

    public function authorize()
    {
        return true;
    }
}
