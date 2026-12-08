@extends('layouts.app')

@section('title', 'Akses ditolak — Lumina Learn')

@section('content')
    <section class="mx-auto flex w-full max-w-2xl flex-col items-start px-5 py-24 sm:px-8">
        <p class="font-serif text-5xl italic text-muted">403</p>
        <h1 class="mt-4 text-3xl font-semibold tracking-tight">Halaman ini bukan untuk peran akunmu.</h1>
        <p class="mt-3 text-sm leading-relaxed text-muted">
            Student membuka katalog course, admin bekerja dari panel. Keluar lalu masuk dengan akun yang sesuai.
        </p>
        <div class="mt-8 flex gap-3">
            <a href="{{ route('home') }}" class="btn-primary">Kembali ke beranda</a>
        </div>
    </section>
@endsection
