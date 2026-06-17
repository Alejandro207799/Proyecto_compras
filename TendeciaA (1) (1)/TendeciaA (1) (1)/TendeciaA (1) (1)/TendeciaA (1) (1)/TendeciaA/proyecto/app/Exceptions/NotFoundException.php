<?php

namespace App\Exceptions;

use Illuminate\Foundation\Exceptions\Handler as ExceptionHandler;
use Throwable; // IMPORTANTE: Debe estar aquí para que el método render funcione
use App\Exceptions\NotFoundHttpException; // Tu excepción personalizada

class Handler extends ExceptionHandler
{
    /**
     * El método render es el que decide qué mostrar en pantalla.
     */
    public function render($request, Throwable $exception)
    {
        // Si el error es de tipo NotFoundHttpException, usamos su propio método render
        if ($exception instanceof NotFoundHttpException) {
            return $exception->render($request);
        }

        return parent::render($request, $exception);
    }
}

