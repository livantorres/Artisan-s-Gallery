<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateProjectRequest extends FormRequest
{
    /**
     * Determinar si el usuario está autorizado
     */
    public function authorize(): bool
    {
        return $this->route('project')->user_id === $this->user()->id;
    }

    /**
     * Reglas de validación
     */
    public function rules(): array
    {
        return [
            'title' => 'sometimes|required|string|max:255',
            'description' => 'sometimes|required|string|min:100',
            'featured_image' => 'sometimes|image|mimes:jpeg,png,jpg,gif,webp|max:5120',
            'gallery_images' => 'sometimes|array|max:10',
            'gallery_images.*' => 'image|mimes:jpeg,png,jpg,gif,webp|max:5120',
            'category' => 'sometimes|required|string|max:100',
            'project_url' => 'nullable|url|max:255',
            'is_published' => 'boolean',
        ];
    }

    /**
     * Mensajes de validación personalizados
     */
    public function messages(): array
    {
        return [
            'title.required' => __('El título del proyecto es obligatorio'),
            'description.required' => __('La descripción del proyecto es obligatoria'),
            'description.min' => __('La descripción debe tener al menos 100 caracteres'),
            'featured_image.image' => __('El archivo debe ser una imagen válida'),
            'gallery_images.max' => __('Máximo 10 imágenes en la galería'),
        ];
    }
}