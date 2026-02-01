@extends('layouts.base-web')
@section('title', 'Product Listing Page')
{{-- this page is used to list all products, when they are searched , filter , or any view all button called for particular product section , all related product of that section will be displayed here --}}


@section('content')

    <x-web.product-listing />


@endsection
