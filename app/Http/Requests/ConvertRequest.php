<?php

namespace App\Http\Requests;

use App\Services\UnitConverterService;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Validator;

class ConvertRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

        protected function getRedirectUrl(): string
    {
        $category = strtolower((string) $this->route('category'));

        return $this->redirector->getUrlGenerator()->route('converter.show', [
            'category' => $category,
        ]);
    }

    

    public function rules(UnitConverterService $converterService): array
    {
        $category = strtolower((string) $this->route('category'));
        $supportedCategories = $converterService->getSupportedCategories();
        $validUnits = $supportedCategories[$category] ?? [];

        return [
            'value'     => ['required', 'numeric'],
            'from_unit' => ['required', 'string', Rule::in($validUnits)],
            'to_unit'   => ['required', 'string', Rule::in($validUnits)],
        ];
    }

    public function messages(): array
    {
        return [
            'value.required'     => 'Nilai yang akan dikonversi wajib diisi.',
            'value.numeric'      => 'Nilai yang dimasukkan harus berupa angka yang valid.',
            'from_unit.required' => 'Satuan asal wajib dipilih.',
            'from_unit.in'       => 'Satuan asal tidak valid untuk kategori yang dipilih.',
            'to_unit.required'   => 'Satuan tujuan wajib dipilih.',
            'to_unit.in'         => 'Satuan tujuan tidak valid untuk kategori yang dipilih.',
        ];
    }

    
    public function withValidator(Validator $validator): void
    {
        $validator->after(function (Validator $validator): void {
            if ($validator->errors()->isNotEmpty()) {
                return;
            }

            $category = strtolower((string) $this->route('category'));
            $value    = (float) $this->input('value');
            $fromUnit = strtolower((string) $this->input('from_unit'));

              if (!is_finite($value)) {
                $validator->errors()->add(
                    'value',
                    'Nilai yang dimasukkan terlalu besar untuk diproses.'
                );
                return;
            }

            if (in_array($category, ['length', 'weight'], true) && $value < 0.0) {
                $categoryLabel = $category === 'length' ? 'panjang' : 'berat';
                $validator->errors()->add(
                    'value',
                    "Nilai {$categoryLabel} tidak boleh bernilai negatif (minimal 0)."
                );
                return;
            }

            if ($category === 'temperature') {
                $absoluteZeroThresholds = [
                    'celsius'    => -273.15,
                    'fahrenheit' => -459.67,
                    'kelvin'     => 0.0,
                ];

                $minAllowed = $absoluteZeroThresholds[$fromUnit] ?? -273.15;

                if ($value < $minAllowed) {
                    $unitLabel = ucfirst($fromUnit);
                    $validator->errors()->add(
                        'value',
                        "Nilai suhu tidak boleh berada di bawah nol mutlak ({$minAllowed} {$unitLabel})."
                    );
                }
            }
        });
    }
}