<?php
// Capa de Presentación: Controlador que recibe y responde la petición
require_once '3_Aplicacion.php';

class ProductController {
    private ProductRepository $repo;

    public function __construct() {
        $this->repo = new ProductRepository();
    }

    public function store(array $data): array {
        try {
            $useCase = new CreateProductUseCase($this->repo);
            $product = $useCase->execute($data['name'], (float)$data['price']);
            
            return [
                'status' => 'success',
                'data' => ['id' => $product->id, 'name' => $product->name, 'price' => $product->price]
            ];
        } catch (Exception $e) {
            return ['status' => 'error', 'message' => $e->getMessage()];
        }
    }
}

// Ejecución de prueba de las capas
$controller = new ProductController();
$response = $controller->store(['name' => 'Teclado Mecánico', 'price' => 85.50]);
print_r($response);