<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Local extends Model
{
    protected $table = 'locales';

    protected $fillable = ['nombre', 'activo'];

    protected $casts = [
        'activo' => 'boolean'
    ];

    public function employees()
    {
        return $this->hasMany(Employee::class, 'local_id');
    }
}
