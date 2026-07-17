<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class BukuRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }
    public function rules(): array
    {
        return [
            'judul'=>'string',
            'author_id'=>'array',
            'author_id.*'=>'exists:authors,id',
            'penerbit_id'=>'exists:penerbits,id',
            'tahun_id'=>'exists:tahuns,id'
        ];
    }
}
