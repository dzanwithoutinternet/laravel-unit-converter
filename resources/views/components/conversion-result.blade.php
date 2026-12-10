@props([
    'result' => null,
    'unitLabels' => [],
])

<section aria-live="polite" aria-label="Hasil Konversi">
    @if ($result !== null)
        @php
            $inputValue      = $result['input_value'];
            $formattedResult = $result['formatted_result'];
            $rawResult       = $result['raw_result'];
            $displayResult   = ($rawResult != 0.0 && $formattedResult == 0.0) ? $rawResult : $formattedResult;
            $fromLabel       = $unitLabels[$result['from_unit']] ?? $result['from_unit'];
            $toLabel         = $unitLabels[$result['to_unit']] ?? $result['to_unit'];
        @endphp

        <div class="result-box has-result">
            <span class="result-label">Hasil Konversi</span>
            <p class="result-value">
                {{ $inputValue }} {{ $fromLabel }} = {{ $displayResult }} {{ $toLabel }}
            </p>
            @if ((string) $rawResult !== (string) $displayResult)
                <p class="result-precision">
                    Nilai presisi penuh: {{ $rawResult }} {{ $toLabel }}
                </p>
            @endif
        </div>
    @else
        <div class="result-box">
            <strong class="result-empty-title">Belum Ada Hasil Konversi</strong>
            <p class="text-muted">
                Masukkan nilai angka, pilih satuan asal dan satuan tujuan pada formulir di atas, lalu tekan tombol <strong>Konversi</strong>.
            </p>
        </div>
    @endif
</section>