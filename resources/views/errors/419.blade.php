@extends('layout.admin.guest')

@section('title', 'Sesi Berakhir')

@section('content')
<section class="auth-screen" aria-labelledby="expired-title">
    <div class="auth-card text-center">
        <div class="auth-card__heading">
            <h1 id="expired-title">Sesi telah berakhir</h1>
            <p>Halaman ini kedaluwarsa karena sesi atau token keamanan tidak lagi valid.</p>
        </div>
        <a class="btn btn-primary w-100" href="{{ route('login') }}">Kembali ke halaman masuk</a>
    </div>
</section>
@endsection
