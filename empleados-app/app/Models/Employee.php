<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Employee extends Model
{
    use SoftDeletes;

    /**
     * The table associated with the model.
     *
     * @var string
     */
    protected $table = 'employees';

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'nombres',
        'apellidos',
        'dni',
        'email',
        'fecha_nacimiento',
        'area',
        'cargo',
        'local',
        'fecha_inicio',
        'fecha_fin',
        'tipo_contrato',
        'activo'
    ];

    /**
     * The attributes that should be mutated to dates.
     *
     * @var array
     */
    protected $dates = [
        'fecha_nacimiento',
        'fecha_inicio',
        'fecha_fin',
        'deleted_at'
    ];

    /**
     * The attributes that should be cast to native types.
     *
     * @var array
     */
    protected $casts = [
        'activo' => 'boolean',
    ];

    /**
     * Instantiate the View Presenter for formatting.
     *
     * @return \App\Presenters\EmployeePresenter
     */
    public function present()
    {
        return new \App\Presenters\EmployeePresenter($this);
    }
}
