<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Role extends Model
{
    use HasFactory;

    // Campos que se pueden asignar masivamente
    protected $fillable = ['name'];

    /**
     * Relación: Un rol tiene muchos usuarios.
     */
    public function users()
    {
        return $this->hasMany(User::class);
    }
}
