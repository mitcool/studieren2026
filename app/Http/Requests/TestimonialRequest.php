<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class TestimonialRequest extends FormRequest
{
   
    public function authorize()
    {
        return true;
    }

    public function rules()
    {
        return [
          'name' => 'required|max:50',
          'position' => 'required|max:100',
          'content' => 'required|max:2000',
          'picture' => 'required|max:1000|mimes:png,jpg,svg,jpeg'
        ];
    }
}
