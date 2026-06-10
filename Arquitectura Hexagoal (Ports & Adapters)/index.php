<?php

// PUERTO (Interfaz del dominio)
interface NotificationPort {
    public function send(string $to, string $message): void;
}

// ADAPTADORES DRIVEN (Módulos externos)
class EmailNotification implements NotificationPort {
    public function send(string $to, string $message): void {
        echo " [Email] Enviado a $to: $message\n";
    }
}

class SmsNotification implements NotificationPort {
    public function send(string $to, string $message): void {
        echo " [SMS] Enviado a $to: $message\n";
    }
}

class NullNotification implements NotificationPort {
    public function send(string $to, string $message): void {}
}

// CASO DE USO (Dominio Puro)
class SendWelcomeUseCase {
    public function __construct(private NotificationPort $notifier) {}

    public function execute(string $userContact, string $userName): void {
        $message = "Hola $userName, cuenta creada activamente.";
        $this->notifier->send($userContact, $message);
    }
}

// Ejecución con adaptador intercambiable
$app = new SendWelcomeUseCase(new EmailNotification());
$app->execute("user@test.com", "sofia");