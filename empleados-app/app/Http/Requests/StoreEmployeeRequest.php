<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreEmployeeRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     *
     * @return bool
     */
    public function authorize()
    {
        return true; // Rutas protegidas por middleware auth, por lo que aquí retornamos true
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules()
    {
        return [
            'nombres' => 'required|string|max:100',
            'apellidos' => 'required|string|max:100',
            'dni' => 'required|string|max:15|unique:employees,dni',
            'email' => 'required|email|max:100',
            'fecha_nacimiento' => 'required|date|before:today',
            'area' => 'required|string|max:100',
            'cargo' => 'required|string|max:100',
            'local' => 'required|string|max:100',
            'fecha_inicio' => 'required|date',
            'fecha_fin' => 'nullable|date|after_or_equal:fecha_inicio',
            'tipo_contrato' => 'required|string|max:50',
        ];
    }

    /**
     * Get custom attributes for validator errors.
     *
     * @return array
     */
    public function attributes()
    {
        return [
            'nombres' => __('First Name'),
            'apellidos' => __('Last Name'),
            'dni' => __('DNI'),
            'email' => __('Email'),
            'fecha_nacimiento' => __('Birth Date'),
            'area' => __('Area'),
            'cargo' => __('Position'),
            'local' => __('Location'),
            'fecha_inicio' => __('Start Date'),
            'fecha_fin' => __('End Date'),
            'tipo_contrato' => __('Contract Type'),
        ];
    }
}
