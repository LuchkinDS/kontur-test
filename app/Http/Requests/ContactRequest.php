<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use App\Rules\PhoneRule;

class ContactRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name'  => 'required|string|max:255',
            'phone' => ['required', 'string', new PhoneRule()],
            'email' => 'required|email',
        ];
    }

    public function messages(): array
    {
        return [
            'name.required'  => 'Имя обязательно',
            'phone.required' => 'Телефон обязателен',
            'email.required' => 'Email обязателен',
            'email.email'    => 'Некорректный Email',
        ];
    }
}
