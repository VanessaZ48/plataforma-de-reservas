<?php

namespace App\Exceptions;

use Illuminate\Foundation\Exceptions\Handler as ExceptionHandler;
use Throwable;

class Handler extends ExceptionHandler
{
    /**
     * Reportar o registrar una excepción.
     */
    public function report(Throwable $e): void
    {
        parent::report($e);
    }

    /**
     * Convertir una excepción en una respuesta HTTP.
     */
    public function render($request, Throwable $e)
    {
        return parent::render($request, $e);
    }
}
