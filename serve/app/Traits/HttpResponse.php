<?php

namespace App\Traits;

trait HttpResponse
{
    public function success($data = [], ?string $message = null, int $statusCode = 200)
    {
        return response()->json([
            'success' => true,
            'message' => $message,
            'data' => $data,
        ], $statusCode);
    }

    public function error(?string $message, int $statusCode = 500)
    {
        return response()->json([
            'success' => false,
            'message' => $message,
        ], $statusCode);
    }

    public function errorFromException(?\Throwable $exception, int $defaultStatusCode = 500)
    {
        $statusCode = $exception?->getCode() ?: $defaultStatusCode;

        if (! is_int($statusCode) || $statusCode < 400 || $statusCode > 599) {
            $statusCode = $defaultStatusCode;
        }

        return $this->error($exception?->getMessage(), $statusCode);
    }
}
