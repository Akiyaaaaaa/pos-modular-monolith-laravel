<?php

namespace App\Exceptions;

use Exception;

class PosException extends Exception
{
    protected int $httpStatus;
    protected string $moduleCode;
    protected string $specificCode;

    public function __construct(int $httpStatus, string $moduleCode, string $specificCode, string $message = "")
    {
        parent::__construct($message);
        $this->httpStatus = $httpStatus;
        $this->moduleCode = str_pad($moduleCode, 2, '0', STR_PAD_LEFT);
        $this->specificCode = str_pad($specificCode, 2, '0', STR_PAD_LEFT);
    }

    public function getHttpStatus(): int
    {
        return $this->httpStatus;
    }

    public function getErrorCode(): string
    {
        return $this->httpStatus . $this->moduleCode . $this->specificCode;
    }
}
