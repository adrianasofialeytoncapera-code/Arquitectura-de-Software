<?php
// Capa de Aplicación: Orquestación de casos de uso y validaciones
require_once '2_Infraestructura.php';

class CreateProductUseCase {
    public function __construct(private ProductRepository $repo) {}

    public function execute(string $name, float $price): Product {
        if ($price <= 0) {
            throw new InvalidArgumentException("El precio debe ser mayor a 0.");
        }

        $product = new Product(null, $name, $price);
        return $this->repo->save($product);
    }
}