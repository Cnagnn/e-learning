@extends('layouts.app')

@section('title', 'Tidak ditemukan — Lumina Learn')

@section('content')
    <section class="mx-auto flex w-full max-w-2xl flex-col items-start px-5 py-24 sm:px-8">
        <p class="font-serif text-5xl italic text-muted">404</p>
        <h1 class="mt-4 text-3xl font-semibold tracking-tight">Halaman atau lesson ini tidak ada.</h1>
        <p class="mt-3 text-sm leading-relaxed text-muted">
            Mungkin tautannya salah, atau course masih draft sehingga belum bisa dibuka.
        </p>
        <div class="mt-8 flex gap-3">
            <a href="{{ route('courses.index') }}" class="btn-primary">Kembali ke katalog</a>
            <a href="{{ route('home') }}" class="btn-ghost">Beranda</a>
        </div>
    </section>
@endsection
