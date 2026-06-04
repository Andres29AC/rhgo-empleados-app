<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Contract extends Model
{
    protected $table = 'contracts';

    protected $fillable = [
        'employee_id',
        'tipo_contrato',
        'fecha_inicio',
        'fecha_fin',
        'activo'
    ];

    protected $dates = [
        'fecha_inicio',
        'fecha_fin'
    ];

    protected $casts = [
        'activo' => 'boolean'
    ];

    public function employee()
    {
        return $this->belongsTo(Employee::class, 'employee_id');
    }

    public function present()
    {
        return new \App\Presenters\ContractPresenter($this);
    }
}
