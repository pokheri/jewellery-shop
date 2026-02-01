@extends('layouts.base-web')

@section('title', 'Home - Luxury Jewelry Store')



@section('content')
    {{-- banner slider  --}}
    <x-web.slider />

    {{--  product category  --}}
    <x-web.product-category />

    {{-- best seller  --}}
    <x-web.best-seller />

    {{-- products sectioin, containing 8 product for each category  --}}
    <x-web.product-section title="Exquisite Rings Collection" bgColor="white"
        subtitle="Discover our finest selection of handcrafted rings" buttonText="View all Rings" />

    {{-- Necklace section --}}
    <x-web.product-section title="Exquisite Necklace Collection" bgColor="gray-50"
        subtitle="Add a touch of sophistication to your ensemble" buttonText="View all Necklace" />

    {{-- Earrings section --}}
    <x-web.product-section title="Sparkling Earrings for Every Style" bgColor="white"
        subtitle="Light up your look with our earring collection" buttonText="View all Earrings" />

    <x-web.product-detail />

    {{-- Bracelet section --}}
    <x-web.product-section title="Luxury Bracelet Collection" bgColor="gray-50"
        subtitle="From delicate chains to bold cuffs" buttonText="View all Bracelet" />

    <x-web.about-us />
    <x-web.product-listing />

    {{-- Modal Components (usually hidden) --}}
    <x-web.wishlist />
    <x-web.cart />
    <x-web.profile />
@endsection
