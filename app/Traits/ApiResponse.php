<?php

namespace App\Traits;

trait ApiResponse
{
    /**
     * Standard JSON Response
     */
    protected function jsonResponse(
        bool $success,
        string $message,
        $data = null,
        ?array $errors = null,
        ?string $errorCode = null,
        int $httpStatus = 200
    ) {
        $response = [
            'success' => $success,
            'message' => $message,
            'error_code' => $errorCode,
            'data' => $data,
            'errors' => $errors,
        ];

        return response()->json($response, $httpStatus);
    }

    public function successResponse(string $message, $data = null, int $httpStatus = 200)
    {
        return $this->jsonResponse(true, $message, $data, null, null, $httpStatus);
    }

    public function errorResponse(
        string $message,
        ?string $errorCode = null,
        ?array $errors = null,
        int $httpStatus = 400
    ) {
        return $this->jsonResponse(false, $message, null, $errors, $errorCode, $httpStatus);
    }
}
