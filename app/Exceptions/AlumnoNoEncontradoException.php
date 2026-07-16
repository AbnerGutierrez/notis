<?php
// app/Exceptions/AlumnoNoEncontradoException.php

namespace App\Exceptions;

use Exception;

class AlumnoNoEncontradoException extends Exception
{
    public function __construct(protected string $codigo)
    {
        parent::__construct("No se encontró ningún alumno con el código QR: {$codigo}");
    }

    public function getCodigo(): string
    {
        return $this->codigo;
    }
}
