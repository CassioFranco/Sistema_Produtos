<?php

namespace App\Services;

class ProductService
{
    public function calcularTotal(array $produtos)
    {
        return array_sum(array_column($produtos, 'price'));
    }
}
