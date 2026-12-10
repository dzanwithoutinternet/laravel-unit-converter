@extends('layouts.app')

@section('title')
    @if ($activeCategory !== null && isset($categories[$activeCategory]))
        {{ $categories[$activeCategory] }} - Unit Converter
    @else
        Unit Converter - Pilih Kategori Konversi
    @endif
@endsection

@section('content')
    @if ($activeCategory === null)
        @include('converter.partials.home')
    @else
        @include('converter.partials.category-form')
    @endif
@endsection