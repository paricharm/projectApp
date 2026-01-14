<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class adminRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'email' => 'required|email',
            'password' => 'required|min:6|numeric',
            'checkbox' => 'required'
        ];
    }

    public function messages()
    {
        return  [
            'email.required' =>'Email is required',
            'email.email' =>'Enter Only Valid Email',
            'password.required' =>'Password is required',
            'password.min:6' => 'Password required minimum 6 character',
            'password.numeric' => 'Password numeric only',
            'checkbox.required' => 'Please check out box!',
        ];
    }
}
