<?php

class CreateProductCommand {
    public function __construct(public readonly string $name, public readonly float $price) {}
}

// EJERCICIO: Comando de actualización
class UpdateProductCommand {
    public function __construct(public readonly int $id, public readonly string $name) {}
}

// COMMAND BUS GENÉRICO
class CommandBus {
    private array $handlers = [];

    public function register(string $commandClass, callable $handler): void {
        $this->handlers[$commandClass] = $handler;
    }

    public function dispatch(object $command): void {
        $commandClass = get_class($command);
        if (!isset($this->handlers[$commandClass])) {
            throw new Exception("No existe handler para [$commandClass]");
        }
        $handler = $this->handlers[$commandClass];
        $handler($command);
    }
}

$bus = new CommandBus();

$bus->register(CreateProductCommand::class, function(CreateProductCommand $cmd) {
    echo "[Command] Creando producto: {$cmd->name}\n";
});

$bus->register(UpdateProductCommand::class, function(UpdateProductCommand $cmd) {
    echo " [Command] Actualizando producto ID {$cmd->id} a: {$cmd->name}\n";
});

$bus->dispatch(new CreateProductCommand("Audífonos", 50.0));
$bus->dispatch(new UpdateProductCommand(1, "Audífonos Pro"));