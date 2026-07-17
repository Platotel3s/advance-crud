<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class AdminRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }
    public function rules(): array
    {
        return [
            'username'=>'string',
            'email'=>'string',
            'password'=>'string',
            'role'=>'string'
        ];
    }
}
