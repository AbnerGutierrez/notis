<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;


class Alumno extends Model
{
    protected $fillable = ['codigo_qr','nombre', 'telefono_padre', 'chat_id_padre', 'estado'];

    protected static function booted()
    {
        static::creating(function ($alumno) {
            $alumno->codigo_qr = (string) Str::uuid();
        });
    }
}
