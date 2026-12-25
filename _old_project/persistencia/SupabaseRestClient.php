<?php
declare(strict_types=1);

final class SupabaseRestClient
{
    private string $baseUrl;
    private string $apiKey;
    private bool $usesLegacyJwt;

    public function __construct(string $baseUrl, string $apiKey)
    {
        if ($baseUrl === '' || $apiKey === '') {
            throw new RuntimeException('Configura SUPABASE_URL y SUPABASE_SECRET_KEY en el entorno de PHP.');
        }
        $this->baseUrl = $baseUrl;
        $this->apiKey = $apiKey;
        $this->usesLegacyJwt = substr_count($apiKey, '.') === 2;
    }

    public function request(string $method, string $tableOrFunction, array $query = [], ?array $body = null, ?string $prefer = null): array
    {
        $path = 'rest/v1/' . $tableOrFunction;
        $url = $this->baseUrl . '/' . $path;
        if ($query !== []) {
            $parameters = [];
            foreach ($query as $key => $value) {
                $parameters[] = $key . '=' . rawurlencode((string) $value);
            }
            $url .= '?' . implode('&', $parameters);
        }

        $headers = [
            'apikey: ' . $this->apiKey,
            'Accept: application/json',
        ];
        if ($this->usesLegacyJwt) {
            $headers[] = 'Authorization: Bearer ' . $this->apiKey;
        }
        if ($body !== null) {
            $headers[] = 'Content-Type: application/json';
        }
        if ($prefer !== null) {
            $headers[] = 'Prefer: ' . $prefer;
        }

        $curl = curl_init($url);
        if ($curl === false) {
            throw new RuntimeException('No se pudo iniciar la conexión con Supabase.');
        }
        curl_setopt_array($curl, [
            CURLOPT_CUSTOMREQUEST => $method,
            CURLOPT_HTTPHEADER => $headers,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_CONNECTTIMEOUT => 5,
            CURLOPT_TIMEOUT => 15,
        ]);
        if ($body !== null) {
            curl_setopt($curl, CURLOPT_POSTFIELDS, json_encode($body, JSON_UNESCAPED_UNICODE | JSON_THROW_ON_ERROR));
        }

        $responseBody = curl_exec($curl);
        $statusCode = (int) curl_getinfo($curl, CURLINFO_RESPONSE_CODE);
        $curlError = curl_error($curl);
        curl_close($curl);

        if ($responseBody === false) {
            error_log('Supabase connection error: ' . $curlError);
            throw new RuntimeException('No se pudo conectar con Supabase: ' . $curlError);
        }

        $decoded = $responseBody === '' ? [] : json_decode($responseBody, true);
        if ($statusCode < 200 || $statusCode >= 300) {
            $errorCode = is_array($decoded) ? ($decoded['code'] ?? 'unknown') : 'invalid-response';
            error_log('Supabase REST error (' . $statusCode . ', ' . (string) $errorCode . ').');
            throw new SupabaseRequestException($statusCode);
        }
        if (!is_array($decoded)) {
            throw new RuntimeException('Supabase devolvió una respuesta no válida.');
        }
        return $decoded;
    }
}
