<?php

class EventBus {
    private array $listeners = [];
    private array $onceListeners = [];

    public function subscribe(string $event, callable $handler): void {
        $this->listeners[$event][] = $handler;
    }

    // EJERCICIO: Ejecutar una sola vez
    public function subscribeOnce(string $event, callable $handler): void {
        $this->onceListeners[$event][] = $handler;
    }

    // EJERCICIO: Cancelar suscripción
    public function unsubscribe(string $event, callable $handler): void {
        if (!isset($this->listeners[$event])) return;
        foreach ($this->listeners[$event] as $index => $registeredHandler) {
            if ($registeredHandler === $handler) {
                unset($this->listeners[$event][$index]);
            }
        }
    }

    public function publish(string $event, array $payload): void {
        foreach ($this->listeners[$event] ?? [] as $handler) {
            $handler($payload);
        }

        if (isset($this->onceListeners[$event])) {
            foreach ($this->onceListeners[$event] as $handler) {
                $handler($payload);
            }
            unset($this->onceListeners[$event]);
        }
    }
}

// Inicialización de prueba
$bus = new EventBus();
$welcomeEmail = function($user) { echo " Email de bienvenida enviado a: {$user['email']}\n"; };
$bus->subscribe('user.registered', $welcomeEmail);
$bus->publish('user.registered', ['id' => 1, 'email' => 'test@example.com']);