<?php
// app/Http/Middleware/JsonResponseMiddleware.php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;

class JsonResponseMiddleware
{
    public function handle(Request $request, Closure $next)
    {
        $response = $next($request);

        if ($response instanceof JsonResponse) {
            $response->setEncodingOptions(
                JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT | JSON_UNESCAPED_UNICODE
            );

            // Limpiar datos para evitar referencias circulares
            $data = $response->getData(true);

            if (isset($data['data']) && is_object($data['data'])) {
                $data['data'] = $this->cleanData($data['data']);
                $response->setData($data);
            }
        }

        return $response;
    }

    private function cleanData($data)
    {
        if (is_array($data) || is_object($data)) {
            foreach ($data as $key => $value) {
                if (is_object($value) && method_exists($value, 'toArray')) {
                    $data[$key] = $value->toArray();
                }

                if (is_array($value) || is_object($value)) {
                    $data[$key] = $this->cleanData($value);
                }
            }
        }

        return $data;
    }
}
