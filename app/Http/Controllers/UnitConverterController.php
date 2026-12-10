<?php

namespace App\Http\Controllers;

use App\Http\Requests\ConvertRequest;
use App\Services\UnitConverterService;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;
use InvalidArgumentException;

class UnitConverterController extends Controller
{
    public function __construct(
        private readonly UnitConverterService $converterService
    ) {}

    public function index(): View
    {
        return view('converter.index', [
            'categories'     => $this->getCategoryLabels(),
            'activeCategory' => null,
            'units'          => [],
            'unitLabels'     => [],
        ]);
    }

    public function show(string $category): View
    {
        $category = strtolower($category);
        $supportedCategories = $this->converterService->getSupportedCategories();

        if (!array_key_exists($category, $supportedCategories)) {
            abort(404, 'Kategori konversi tidak ditemukan.');
        }

        return view('converter.index', [
            'categories'     => $this->getCategoryLabels(),
            'activeCategory' => $category,
            'units'          => $supportedCategories[$category],
            'unitLabels'     => $this->getUnitLabels($category),
        ]);
    }

    public function convert(ConvertRequest $request, string $category): RedirectResponse
    {
        $category = strtolower($category);
        $validated = $request->validated();

        $value    = (float) $validated['value'];
        $fromUnit = $validated['from_unit'];
        $toUnit   = $validated['to_unit'];

        try {
            $rawResult       = $this->converterService->convert($category, $value, $fromUnit, $toUnit);
            $formattedResult = $this->converterService->formatResult($rawResult, 6);
        } catch (InvalidArgumentException $e) {
            return redirect()
                ->route('converter.show', ['category' => $category])
                ->withInput()
                ->withErrors(['conversion' => 'Permintaan konversi tidak dapat diproses. Periksa kembali satuan dan nilai input.']);
        }

        return redirect()
            ->route('converter.show', ['category' => $category])
            ->withInput()
            ->with('conversionResult', [
                'input_value'      => $value,
                'from_unit'        => $fromUnit,
                'to_unit'          => $toUnit,
                'raw_result'       => $rawResult,
                'formatted_result' => $formattedResult,
            ]);
    }

    private function getCategoryLabels(): array
    {
        return [
            'length'      => 'Panjang (Length)',
            'weight'      => 'Berat (Weight)',
            'temperature' => 'Suhu (Temperature)',
        ];
    }

    private function getUnitLabels(string $category): array
    {
        $labels = [
            'length' => [
                'mm' => 'Millimeter (mm)', 'cm' => 'Centimeter (cm)', 'm' => 'Meter (m)',
                'km' => 'Kilometer (km)', 'inch' => 'Inch (in)', 'foot' => 'Foot (ft)',
                'yard' => 'Yard (yd)', 'mile' => 'Mile (mi)',
            ],
            'weight' => [
                'mg' => 'Milligram (mg)', 'g' => 'Gram (g)', 'kg' => 'Kilogram (kg)',
                'ounce' => 'Ounce (oz)', 'pound' => 'Pound (lb)',
            ],
            'temperature' => [
                'celsius' => 'Celsius (°C)', 'fahrenheit' => 'Fahrenheit (°F)', 'kelvin' => 'Kelvin (K)',
            ],
        ];

        return $labels[$category] ?? [];
    }
}