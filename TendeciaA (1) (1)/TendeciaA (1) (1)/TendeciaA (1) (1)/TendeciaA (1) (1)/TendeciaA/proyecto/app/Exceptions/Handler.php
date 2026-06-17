<?php

namespace App\Exceptions;

use Illuminate\Foundation\Exceptions\Handler as ExceptionHandler;
use Throwable;

class Handler extends ExceptionHandler
{
    protected $dontReport = [
        //
    ];

    public function register()
    {
        $this->reportable(function (Throwable $e) {
            //
        });
    }

    /**
     * Renderiza la excepción en una respuesta HTTP.
     */
    public function render($request, Throwable $exception)
    {
        // Si es una excepción HTTP (404, 403, 500, etc.)
        if ($this->isHttpException($exception)) {
            $status = $exception->getStatusCode();

            // Verificamos si existe una vista para ese código de error (403, 404, 419, 500, 503)
            if (view()->exists("errors.{$status}")) {
                return response()->view("errors.{$status}", ['exception' => $exception], $status);
            }
        }

        return parent::render($request, $exception);
    }
}