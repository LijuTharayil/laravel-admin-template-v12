<?php

namespace App\Helpers;

use Illuminate\Http\JsonResponse;

class ApiResponseHelper
{
    /**
     * Standardized Success Response
     *
     * @param mixed $data
     * @param string $message
     * @param string $messageCode
     * @param int $status
     * @return JsonResponse
     */
    public static function success($data = [], string $message = '', string $messageCode = 'success', int $status = 200): JsonResponse
    {
        return response()->json([
            'success' => true,
            'status' => $status,
            'message' => $message,
            'message_code' => $messageCode,
            'data' => $data,
            'errors' => [],
            'exception' => ''
        ], $status);
    }

    /**
     * Standardized Error Response
     *
     * @param string $message
     * @param string $messageCode
     * @param int $status
     * @param array $errors
     * @param string $exception
     * @return JsonResponse
     */
    public static function error(string $message = 'Oops!... Something Went Wrong', string $messageCode = 'error', int $status = 500, array $errors = [], string $exception = ''): JsonResponse
    {
        return response()->json([
            'success' => false,
            'status' => $status,
            'message' => $message,
            'message_code' => $messageCode,
            'data' => [],
            'errors' => $errors,
            'exception' => $exception
        ], $status);
    }
}
