<?php

namespace Tests\Feature;

use Tests\TestCase;

class UnitConverterFeatureTest extends TestCase
{
    public function test_home_page_loads_and_displays_all_categories(): void
    {
        $response = $this->get(route('converter.index'));
        $response->assertStatus(200);
        $response->assertSee('Selamat Datang di Unit Converter');
        $response->assertSee('Panjang (Length)');
        $response->assertSee('Berat (Weight)');
        $response->assertSee('Suhu (Temperature)');
    }

    public function test_each_category_page_loads_with_appropriate_units_and_initial_empty_result_state(): void
    {
        $lengthResponse = $this->get(route('converter.show', ['category' => 'length']));
        $lengthResponse->assertStatus(200);
        $lengthResponse->assertSee('Konversi Satuan Panjang');
        $lengthResponse->assertSee('Millimeter (mm)');
        $lengthResponse->assertSee('Belum Ada Hasil Konversi');
        $lengthResponse->assertSee('name="_token"', false);

        $weightResponse = $this->get(route('converter.show', ['category' => 'weight']));
        $weightResponse->assertStatus(200);
        $weightResponse->assertSee('Kilogram (kg)');

        $tempResponse = $this->get(route('converter.show', ['category' => 'temperature']));
        $tempResponse->assertStatus(200);
        $tempResponse->assertSee('Celsius (°C)');
    }

    public function test_valid_length_conversion_displays_accurate_result_and_retains_form_inputs(): void
    {
        $response = $this->followingRedirects()
            ->from(route('converter.show', ['category' => 'length']))
            ->post(route('converter.convert', ['category' => 'length']), [
                'value'     => '2.5',
                'from_unit' => 'km',
                'to_unit'   => 'm',
            ]);

        $response->assertStatus(200);
        $response->assertSee('2.5 Kilometer (km) = 2500 Meter (m)');
        $response->assertSee('value="2.5"', false);
    }

    public function test_invalid_inputs_are_rejected_and_validation_messages_are_rendered_on_form(): void
    {
        $emptyResponse = $this->followingRedirects()
            ->post(route('converter.convert', ['category' => 'length']), [
                'value' => '', 'from_unit' => 'm', 'to_unit' => 'km',
            ]);
        $emptyResponse->assertStatus(200);
        $emptyResponse->assertSee('Nilai yang akan dikonversi wajib diisi.');

        $infiniteResponse = $this->followingRedirects()
            ->post(route('converter.convert', ['category' => 'length']), [
                'value' => '1e309', 'from_unit' => 'm', 'to_unit' => 'km',
            ]);
        $infiniteResponse->assertStatus(200);
        $infiniteResponse->assertSee('Nilai yang dimasukkan terlalu besar untuk diproses.');
    }

    public function test_unknown_category_or_invalid_units_do_not_cause_unhandled_server_errors(): void
    {
        $this->get('/converter/volume')->assertStatus(404);
        $this->post('/converter/volume', ['value' => '10', 'from_unit' => 'liter', 'to_unit' => 'ml'])->assertStatus(404);

        $invalidUnitResp = $this->followingRedirects()
            ->post(route('converter.convert', ['category' => 'length']), [
                'value' => '10', 'from_unit' => 'kg', 'to_unit' => 'satuan_asing',
            ]);
        $invalidUnitResp->assertStatus(200);
        $invalidUnitResp->assertSee('Satuan asal tidak valid untuk kategori yang dipilih.');
        $invalidUnitResp->assertDontSee('InvalidArgumentException');
    }
}