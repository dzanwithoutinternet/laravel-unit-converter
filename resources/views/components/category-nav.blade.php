@props([
    'categories' => [],
    'activeCategory' => null,
])

<nav class="category-nav" aria-label="Navigasi Kategori Konversi">
    <a
        href="{{ route('converter.index') }}"
        class="nav-link {{ $activeCategory === null ? 'is-active' : '' }}"
        @if ($activeCategory === null) aria-current="page" @endif
    >
        Beranda
    </a>

    @foreach ($categories as $categoryKey => $categoryLabel)
        @php
            $isCurrent = $activeCategory === $categoryKey;
        @endphp
        <a
            href="{{ route('converter.show', ['category' => $categoryKey]) }}"
            class="nav-link {{ $isCurrent ? 'is-active' : '' }}"
            @if ($isCurrent) aria-current="page" @endif
        >
            {{ $categoryLabel }}
        </a>
    @endforeach
</nav>