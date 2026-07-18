<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class TahunRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }
    public function rules(): array
    {
        return [
            'tahun'=>'string',
            'user_id'=>'exists:users,id'
        ];
    }
}
