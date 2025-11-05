<?php

namespace Tests\Unit;

use PHPUnit\Framework\TestCase;
use App\Services\ProductService;

class ProductServiceTest extends TestCase
{
    public function test_calcula_valor_total_dos_produtos()
    {
        $service = new ProductService();

        $produtos = [
            ['name' => 'Produto A', 'price' => 10.50],
            ['name' => 'Produto B', 'price' => 20.25],
            ['name' => 'Produto C', 'price' => 5.25],
        ];

        $resultado = $service->calcularTotal($produtos);

        $this->assertEquals(36.00, $resultado);
    }

    public function test_lista_vazia_retorna_zero()
    {
        $service = new ProductService();

        $resultado = $service->calcularTotal([]);

        $this->assertEquals(0, $resultado);
    }

    public function test_calcula_total_com_valores_decimais()
    {
        $service = new ProductService();

        $produtos = [
            ['name' => 'Produto X', 'price' => 9.99],
            ['name' => 'Produto Y', 'price' => 10.01],
        ];

        $resultado = $service->calcularTotal($produtos);

        $this->assertEquals(20.00, $resultado);
    }
}
