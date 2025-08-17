<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreClientRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name' => 'required|string|max:150',
            'rg' => 'nullable|string|max:11',
            'cpf' => 'nullable|string|max:18',
            'phone' => 'nullable|string|max:20',
            'mobile' => 'nullable|string|max:20',
            'email' => 'nullable|email|max:150',
            'gender' => 'nullable|in:M,F',
            'birth_date' => 'nullable|date',
        ];
    }

    public function messages(): array
    {
        return [
            'name.required' => 'O campo Nome é obrigatório.',
            'name.string' => 'O campo Nome deve ser uma string.',
            'name.max' => 'O campo Nome não pode ter mais de 150 caracteres.',

            'rg.string' => 'O campo RG deve ser uma string.',
            'rg.max' => 'O campo RG não pode ter mais de 11 caracteres.',

            'cpf.string' => 'O campo CPF deve ser uma string.',
            'cpf.max' => 'O campo CPF não pode ter mais de 18 caracteres.',

            'phone.string' => 'O campo Telefone deve ser uma string.',
            'phone.max' => 'O campo Telefone não pode ter mais de 20 caracteres.',

            'mobile.string' => 'O campo Celular deve ser uma string.',
            'mobile.max' => 'O campo Celular não pode ter mais de 20 caracteres.',

            'email.email' => 'O campo Email deve ser um endereço de email válido.',
            'email.max' => 'O campo Email não pode ter mais de 150 caracteres.',

            'gender.in' => 'O campo Sexo deve ser Masculino (M) ou Feminino (F).',

            'birth_date.date' => 'O campo Data de Nascimento deve ser uma data válida.',
        ];
    }
}
