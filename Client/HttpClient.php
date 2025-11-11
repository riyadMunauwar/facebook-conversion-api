<?php

declare(strict_types=1);

namespace Riyad\FacebookConversionApi\Client;

use Riyad\FacebookConversionApi\Exceptions\ApiException;

final class HttpClient
{
    public function post(string $url, array $data, array $headers, int $timeout): array
    {
        $ch = curl_init($url);
        
        if ($ch === false) {
            throw new ApiException('Failed to initialize cURL');
        }

        curl_setopt_array($ch, [
            CURLOPT_POST => true,
            CURLOPT_POSTFIELDS => json_encode($data),
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_HTTPHEADER => $headers,
            CURLOPT_TIMEOUT => $timeout,
            CURLOPT_SSL_VERIFYPEER => true,
        ]);

        $response = curl_exec($ch);
        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        $error = curl_error($ch);
        
        curl_close($ch);

        if ($response === false) {
            throw new ApiException("cURL error: {$error}");
        }

        $decoded = json_decode($response, true);

        if (json_last_error() !== JSON_ERROR_NONE) {
            throw new ApiException('Invalid JSON response from Facebook API');
        }

        if ($httpCode >= 400) {
            $errorMessage = $decoded['error']['message'] ?? 'Unknown error';
            throw new ApiException("Facebook API error (HTTP {$httpCode}): {$errorMessage}");
        }

        return $decoded;
    }
}