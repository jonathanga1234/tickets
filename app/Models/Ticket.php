<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Ticket extends Model
{
    protected $fillable = ['nombre', 'cedula', 'departamento', 'contacto', 'correo', 'tipo', 'descripcion', 'evidencia', 'usuario_id', 'soportista_id', 'estado'];

    public function usuario() {
        return $this->belongsTo(User::class, 'usuario_id');
    }

    public function soportista() {
        return $this->belongsTo(User::class, 'soportista_id');
    }

    public function seguimientos() {
        return $this->hasMany(Seguimiento::class);
    }


}
