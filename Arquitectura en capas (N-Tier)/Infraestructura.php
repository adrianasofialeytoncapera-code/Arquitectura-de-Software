<?php
// Capa de Infraestructura: Persistencia de datos
require_once '1_Dominio.php';

class ProductRepository {
    private array $mockDatabase = []; 

    public function save(Product $product): Product {
        $id = $product->id ?? rand(1, 1000);
        $savedProduct = new Product($id, $product->name, $product->price);
        $this->mockDatabase[$id] = $savedProduct;
        return $savedProduct;
    }

    public function findAll(): array {
        return array_values($this->mockDatabase);
    }
}