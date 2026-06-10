<?php

class UnauthorizedException extends Exception {}

class HttpClient {
    public function get(string $url): array {
        return ['id' => 1, 'name' => 'User Test', 'active' => true];
    }
}

// EJERCICIO: API Gateway
class ApiGateway {
    private array $routingTable = [
        'users'    => 'http://user-service/api/v1/',
        'orders'   => 'http://order-service/api/v1/',
        'payments' => 'http://payment-service/api/v1/'
    ];

    public function route(string $service, string $method, array $data = []): array {
        $startTime = microtime(true);

        if (!isset($this->routingTable[$service])) {
            return ['status' => 404, 'error' => "Servicio '$service' no encontrado."];
        }

        // Simulación de Timeout
        $simulatedLatency = rand(1, 4); 
        if ($simulatedLatency > 3) {
            $this->logRequest($method, $service, $simulatedLatency, "TIMEOUT_ERROR");
            return ['status' => 504, 'error' => "Gateway Timeout: Servicio no respondió."];
        }

        $targetUrl = $this->routingTable[$service] . $method;
        $responseTime = microtime(true) - $startTime;
        
        $this->logRequest($method, $service, $responseTime, "SUCCESS");
        return ['status' => 200, 'forwarded_to' => $targetUrl, 'data' => ['mock_response' => true]];
    }

    private function logRequest(string $method, string $service, float $time, string $status): void {
        echo "📝 [LOG] " . date('Y-m-d H:i:s') . " | Método: $method | Servicio: $service | Tiempo: " . round($time, 2) . "s | Estado: $status\n";
    }
}

$gateway = new ApiGateway();
print_r($gateway->route('orders', 'createOrder'));