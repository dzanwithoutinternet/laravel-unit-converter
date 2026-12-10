@php
    $categoryDescriptions = [
        'length'      => 'Konversi satuan jarak dan panjang seperti millimeter, centimeter, meter, kilometer, inch, foot, yard, dan mile.',
        'weight'      => 'Konversi satuan massa dan berat meliputi milligram, gram, kilogram, ounce, dan pound.',
        'temperature' => 'Konversi skala suhu antara Celsius, Fahrenheit, dan Kelvin dengan validasi batas nol mutlak.',
    ];
@endphp

<section class="card">
    <h1 class="page-title">Selamat Datang di Unit Converter</h1>
    <p class="page-subtitle">
        Aplikasi konversi satuan berbasis web yang memproses perhitungan secara akurat di sisi server.
        Pilih salah satu kategori konversi di bawah ini atau melalui menu navigasi di atas untuk memulai.
    </p>

    <div class="category-grid">
        @foreach ($categories as $categoryKey => $categoryLabel)
            <a href="{{ route('converter.show', ['category' => $categoryKey]) }}" class="category-card">
                <div>
                    <h2 class="category-card-title">{{ $categoryLabel }}</h2>
                    <p class="category-card-desc">
                        {{ $categoryDescriptions[$categoryKey] ?? 'Buka halaman konversi satuan.' }}
                    </p>
                </div>
                <span class="category-card-cta">Buka Konverter &rarr;</span>
            </a>
        @endforeach
    </div>
</section>