<?php

namespace App\Helpers;

class ApiResponse
{
    public static function success($data, string $message = 'Success', int $code = 200)
    {
        return response()->json([
            'message' => $message,
            'data' => $data,
        ], $code);
    }

    public static function error(string $message, int $code = 400)
    {
        return response()->json([
            'message' => $message,
        ], $code);
    }
}