<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\Validator;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Exceptions\HttpResponseException;

abstract class BaseFormRequest extends FormRequest
{
    // Aqui você define o contexto padrão, pode sobrescrever em cada request
    protected string $context = 'default';

    // Aqui você define a mensagem padrão, pode sobrescrever também
    protected string $errorMessage = 'Erro de validação nos dados fornecidos.';

    protected function failedValidation(Validator $validator)
    {
        throw new HttpResponseException(response()->json([
            'status' => 'error',
            'context' => $this->context,
            'errors' => $validator->errors(),
            'message' => $this->errorMessage,
        ], 422));
    }
}
