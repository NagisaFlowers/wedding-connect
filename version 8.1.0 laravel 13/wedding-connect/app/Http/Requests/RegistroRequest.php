<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class RegistroRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'nombre' => ['required', 'string', 'max:40', 'regex:/^[a-zA-ZáéíóúñÑüÜ\s]+$/'],
            'correo' => ['required', 'email', 'max:60'],
            'telefono' => ['required', 'digits:10'],
            'fecha_evento' => ['required', 'date', 'after_or_equal:today'],
            'tipo_evento_id' => ['required', 'exists:tipos_evento,id'],
            'mensaje' => ['nullable', 'string', 'max:5000'],
        ];
    }

    public function messages(): array
    {
        return [
            'nombre.required' => 'El nombre es obligatorio.',
            'nombre.regex' => 'El nombre solo puede contener letras y espacios.',
            'nombre.max' => 'El nombre no puede exceder los 40 caracteres.',
            'correo.required' => 'El correo es obligatorio.',
            'correo.email' => 'El correo electrónico no es válido.',
            'correo.max' => 'El correo no puede exceder los 60 caracteres.',
            'telefono.required' => 'El teléfono es obligatorio.',
            'telefono.digits' => 'El teléfono debe contener exactamente 10 dígitos.',
            'fecha_evento.required' => 'La fecha del evento es obligatoria.',
            'fecha_evento.after_or_equal' => 'La fecha del evento debe ser hoy o una fecha futura.',
            'tipo_evento_id.required' => 'Selecciona un tipo de evento.',
            'tipo_evento_id.exists' => 'El tipo de evento seleccionado no es válido.',
            'mensaje.max' => 'El mensaje no puede exceder las 500 palabras.',
        ];
    }

    protected function prepareForValidation(): void
    {
        if ($this->telefono) {
            $this->merge([
                'telefono' => preg_replace('/\D/', '', $this->telefono),
            ]);
        }
    }
}
