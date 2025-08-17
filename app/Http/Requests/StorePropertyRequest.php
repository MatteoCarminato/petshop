<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StorePropertyRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'title' => 'required|string|max:255',
            'full_title' => 'nullable|string|max:255',
            'code' => 'required|string|max:50|unique:properties,code',
            'bedrooms' => 'nullable|integer|min:0',
            'suite' => 'nullable|integer|min:0',
            'bathrooms' => 'nullable|integer|min:0',
            'parking_spaces' => 'nullable|integer|min:0',
            'price' => 'nullable|numeric',
            'condo_fee' => 'nullable|numeric',
            'iptu' => 'nullable|numeric',
            'area_total' => 'nullable|numeric',
            'area_usable' => 'nullable|numeric',
            'address' => 'nullable|string|max:255',
            'city' => 'required|string|max:100',
            'state' => 'required|string|size:2',
            'zip' => 'nullable|string|max:20',
            'lat' => 'nullable|numeric',
            'lng' => 'nullable|numeric',
            'description' => 'nullable|string',
            'status' => 'required|in:draft,active,paused,sold,rented',
            'photos.*' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:2048',
        ];
    }

    public function messages(): array
    {
        return [
            'title.required' => 'O título da propriedade é obrigatório.',
            'code.required' => 'O código da propriedade é obrigatório.',
            'code.unique' => 'Esse código já está em uso.',
            'status.in' => 'Status inválido.',
            'photos.*.image' => 'O arquivo selecionado deve ser uma imagem.',
            'photos.*.mimes' => 'As imagens devem estar no formato jpeg, png, jpg, gif ou webp.',
            'photos.*.max' => 'Cada imagem deve ter no máximo 2MB.',
        ];
    }
}
