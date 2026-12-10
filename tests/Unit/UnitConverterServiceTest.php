<?php

namespace Tests\Unit;

use App\Services\UnitConverterService;
use InvalidArgumentException;
use PHPUnit\Framework\TestCase;

class UnitConverterServiceTest extends TestCase
{
    private UnitConverterService $service;

    protected function setUp(): void
    {
        parent::setUp();
        $this->service = new UnitConverterService();
    }

    public function test_can_convert_length_correctly(): void
    {
        $result = $this->service->convert('length', 1, 'km', 'm');
        $this->assertEquals(1000.0, $result);

        $result2 = $this->service->convert('length', 5, 'mile', 'cm');
        $this->assertEquals(804672.0, $result2);
    }

    public function test_can_convert_weight_correctly(): void
    {
        $result = $this->service->convert('weight', 1, 'kg', 'g');
        $this->assertEquals(1000.0, $result);

        $result2 = $this->service->convert('weight', 1, 'pound', 'g');
        $this->assertEquals(453.59237, $result2);
    }

    public function test_can_convert_temperature_correctly(): void
    {
        $result = $this->service->convert('temperature', 100, 'celsius', 'fahrenheit');
        $this->assertEquals(212.0, $result);

        $result2 = $this->service->convert('temperature', 32, 'fahrenheit', 'celsius');
        $this->assertEquals(0.0, $result2);
    }

    public function test_throws_exception_for_invalid_category(): void
    {
        $this->expectException(InvalidArgumentException::class);
        $this->service->convert('invalid_category', 10, 'm', 'km');
    }

    public function test_throws_exception_for_invalid_unit(): void
    {
        $this->expectException(InvalidArgumentException::class);
        $this->service->convert('length', 10, 'm', 'invalid_unit');
    }
}