<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Employee extends Model
{
    use SoftDeletes;

    protected $table = 'employees';

    protected $fillable = [
        'nombres',
        'apellidos',
        'dni',
        'email',
        'fecha_nacimiento',
        'area_id',
        'cargo_id',
        'local_id',
        'activo'
    ];

    protected $dates = [
        'fecha_nacimiento',
        'deleted_at'
    ];

    protected $casts = [
        'activo' => 'boolean',
    ];

    public function area()
    {
        return $this->belongsTo(Area::class, 'area_id');
    }

    public function cargo()
    {
        return $this->belongsTo(Cargo::class, 'cargo_id');
    }

    public function local()
    {
        return $this->belongsTo(Local::class, 'local_id');
    }

    public function contracts()
    {
        return $this->hasMany(Contract::class, 'employee_id');
    }

    public function activeContract()
    {
        return $this->hasOne(Contract::class, 'employee_id')->where('activo', true);
    }

    public function present()
    {
        return new \App\Presenters\EmployeePresenter($this);
    }
}
