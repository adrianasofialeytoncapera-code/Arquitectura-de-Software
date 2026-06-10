<?php
// Capa de Dominio: Objeto de negocio puro
class Product {
    public function __construct(
        public readonly ?int   $id,
        public readonly string $name,
        public readonly float  $price
    ) {}
}