<?php

namespace App\Exceptions;

use RuntimeException;

class ValidationException extends RuntimeException
{
    public function __construct(private array $errors)
    {
        parent::__construct('Los datos enviados no son válidos.');
    }

    public function getErrors(): array
    {
        return $this->errors;
    }
}
