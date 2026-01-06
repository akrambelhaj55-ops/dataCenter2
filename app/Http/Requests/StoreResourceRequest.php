<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Auth;

class StoreResourceRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        // Seul l'admin peut ajouter du matériel
        return Auth::check() && Auth::user()->role === 'admin';
    }
    
    public function rules(): array
    {
        return [
            'name' => 'required|string|max:255|unique:resources,name',
            'category_id' => 'required|exists:categories,id',
            'status' => 'required|in:available,busy,maintenance',
        ];
    }
    
    public function messages(): array
    {
        return [
            'name.required' => 'Le nom du matériel est obligatoire.',
            'name.unique' => 'Ce matériel existe déjà dans l\'inventaire.',
            'category_id.exists' => 'La catégorie sélectionnée est invalide.',
        ];
    }
}
