<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class RegisterRequest extends FormRequest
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
            'name' => 'required|min:2|max:50',
            'email' => 'required|email|unique:users|min:7|max:255',
            'password' => 'required|min:6|max:15|confirmed'
        ];
    }

    public function messages(): array
    {
        return [
            'name.required' => 'имя введи дурак',
            'name.min:2' => 'имя не может быть меньше двух символов',
        ];
    }
}
