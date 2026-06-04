<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Cargo extends Model
{
    protected $table = 'cargos';

    protected $fillable = ['nombre', 'activo'];

    protected $casts = [
        'activo' => 'boolean'
    ];

    public function employees()
    {
        return $this->hasMany(Employee::class, 'cargo_id');
    }
}
