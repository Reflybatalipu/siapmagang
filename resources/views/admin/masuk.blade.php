@extends('layouts.admin')

@section('judul', 'Masuk Admin')

@section('isi')
<h1 class="text-2xl font-extrabold">Masuk Admin</h1>

@include('partials.galat')

<form method="POST" action="{{ route('admin.masuk') }}" class="mt-6 space-y-5">
    @csrf
    <label class="block text-sm font-bold">
        Email
        <input type="email" name="email" value="{{ old('email') }}" required autocomplete="username" class="isian">
    </label>
    <label class="block text-sm font-bold">
        Kata sandi
        <input type="password" name="password" required autocomplete="current-password" class="isian">
    </label>
    <button class="tombol tombol-utama w-full">Masuk</button>
</form>
@endsection
