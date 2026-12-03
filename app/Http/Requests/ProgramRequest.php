<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ProgramRequest extends FormRequest
{
    public function authorize()
    {
        return true;
    }

    public function rules()
    {
        $rules = [ 
            'picture' => 'required|max:10000',
            'name_en'=>'required',  
            'name_de' =>'required', 
            'short_description_en' =>'required',
            'short_description_de' =>'required',
            'long_description_en' =>'required', 
            'long_description_de' =>'required',
        ];
        if($this->route()->getName()=='edit-program'){
            $rules['picture'] = 'max:10000';
        }
        return $rules;
    }
}
