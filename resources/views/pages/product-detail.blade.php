@extends('layouts.base-web')

@section('titiel', 'Product detail page')

@section('content')

    <x-web.product-detail />

    <x-web.product-section title="Luxury Bracelet Collection" bgColor="gray-50" subtitle="From delicate chains to bold cuffs"
        buttonText="View all Bracelet" />



@endsection
