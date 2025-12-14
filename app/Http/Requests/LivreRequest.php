<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Str;

class LivreRequest extends FormRequest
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
            'title' => ['required', 'string', 'max:255'],
            'author' => ['required', 'string', 'max:255'],
            'description' => ['string'],
            'image' => ['required', 'url', 'max:500'], // Valide que c'est une URL
            'publication_date' => ['required','date'],
            'file_path' => ['required', 'file', 'max:30720'], //, 'mimes:pdf'
            'pages' => ['required', 'integer', 'min:1'], // 10MB max, PDF uniquement
            'category_id' => ['required','exists:categories,id'],
        ];
    }

    // cette methode permet de preparer les données avant validation
    protected function prepareForValidation(){
        $this->merge([
            'description' => $this->input('description') ?: Str::slug($this->input('title')),
        ]);
    }
}