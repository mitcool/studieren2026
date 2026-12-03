<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use App\Rules\Recaptcha;

class LoginRequest extends FormRequest
{
   
    public function authorize()
    {
        return true;
    }
    public function rules()
    {
        $rules = [
            'email' => 'required',
            'password' => 'required',
        ];

        // reCAPTCHA is skipped locally: the site key isn't valid for local domains.
        if (!app()->environment('local')) {
            $rules['g-recaptcha-response'] = ['required', 'string', new Recaptcha];
        }

        return $rules;
    }

    public function messages()
    {
        return [
            'g-recaptcha-response.required' => 'Please confirm that you are not a robot.',
        ];
    }
}
