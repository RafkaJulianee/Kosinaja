@extends('layouts.public')

@section('title', 'KosinAja - Temukan Kos Nyaman & Kelola Properti Lebih Mudah')

@section('content')
    <div id="navProgressBar" aria-hidden="true"></div>
    <div id="pageTransitionCurtain" aria-hidden="true"></div>

    @include('public.partials.navbar')

    <div id="pageWrapper">
        @include('public.partials.hero')

        <main>
            @include('public.partials.keunggulan')
            @include('public.partials.katalog-kos')
            @include('public.partials.paket-mitra')
        </main>

        @include('public.partials.footer')
    </div>

    @include('public.partials.modal-detail-kos')
@endsection
