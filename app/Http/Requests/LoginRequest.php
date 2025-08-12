<?php

namespace App\Http\Requests;

class LoginRequest extends BaseFormRequest
{
    protected string $context = 'login';
    protected string $errorMessage = 'Credenciais inválidas.';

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
            'email' => 'required|email|max:60',
            'password' => 'required|string|max:250',
        ];
    }

    public function messages(): array
    {
        return [
            'email.required' => 'O e-mail é obrigatório.',
            'email.email' => 'Informe um e-mail válido.',
            'password.required' => 'A senha é obrigatória.',
            'password.max' => 'A senha deve ter no máximo 250 caracteres.',
        ];
    }
}
