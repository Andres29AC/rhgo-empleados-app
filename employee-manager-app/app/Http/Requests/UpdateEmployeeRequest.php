<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateEmployeeRequest extends FormRequest
{
    public function authorize()
    {
        return true;
    }

    public function rules()
    {
        $employeeId = $this->route('employee');

        return [
            'nombres' => 'required|string|max:100',
            'apellidos' => 'required|string|max:100',
            'dni' => 'required|numeric|digits:8|unique:employees,dni,' . $employeeId,
            'email' => 'required|email|max:100|unique:employees,email,' . $employeeId,
            'fecha_nacimiento' => 'required|date|before:today',
            'area_id' => 'required|exists:areas,id',
            'cargo_id' => 'required|exists:cargos,id',
            'local_id' => 'required|exists:locales,id',
            // Estos campos son opcionales al editar, ya que solo se modifican si se envían.
            'fecha_inicio' => 'sometimes|required|date',
            'fecha_fin' => 'sometimes|nullable|date|after_or_equal:fecha_inicio',
            'tipo_contrato' => 'sometimes|required|string|max:50',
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
