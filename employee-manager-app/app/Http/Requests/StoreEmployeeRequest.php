<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreEmployeeRequest extends FormRequest
{
    public function authorize()
    {
        return true;
    }

    public function rules()
    {
        return [
            'nombres' => 'required|string|max:100',
            'apellidos' => 'required|string|max:100',
            'dni' => 'required|numeric|digits:8|unique:employees,dni',
            'email' => 'required|email|max:100|unique:employees,email',
            'fecha_nacimiento' => 'required|date|before:today',
            'area_id' => 'required|exists:areas,id',
            'cargo_id' => 'required|exists:cargos,id',
            'local_id' => 'required|exists:locales,id',
            'fecha_inicio' => 'required|date',
            'fecha_fin' => 'nullable|date|after_or_equal:fecha_inicio',
            'tipo_contrato' => 'required|string|max:50',
        ];
    }

    public function attributes()
    {
        return [
            'nombres' => __('First Name'),
            'apellidos' => __('Last Name'),
            'dni' => __('DNI'),
            'email' => __('Email'),
            'fecha_nacimiento' => __('Birth Date'),
            'area_id' => __('Area'),
            'cargo_id' => __('Position'),
            'local_id' => __('Location'),
            'fecha_inicio' => __('Start Date'),
            'fecha_fin' => __('End Date'),
            'tipo_contrato' => __('Contract Type'),
        ];
    }
}
