<?php

namespace App\Exceptions;

use Exception;

class MaintenanceException extends Exception
{
    public function render($request)
    {
        return response()->view('errors.503', [], 503);
    }
}