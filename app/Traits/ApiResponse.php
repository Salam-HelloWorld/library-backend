<?php

namespace App\Traits;

trait ApiResponse
{
    public function success($data, $status = 200)
    {
        return response()->json([
            'data' => $data,
        ], $status);
    }

    public function error($code, $message, $status = 400, $fields = null)
    {
        return response()->json([
            'error' => [
                'code'    => $code,
                'message' => $message,
                'fields'  => $fields,
            ],
        ], $status);
    }
    
}
