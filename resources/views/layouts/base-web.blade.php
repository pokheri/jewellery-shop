@extends('layouts.app-layout')



@section('body')
    <x-web.header />

    <main class="pt-20">
        @yield('content')
    </main>

    <x-web.footer />
@endsection
