@extends('layouts.guest')
@section('title', 'Lupa Password')

@section('content')
<div class="max-w-md mx-auto px-6 py-10">
  <h1 class="text-2xl font-bold mb-6 text-center">Lupa Password</h1>
  @include('partials.guest-alert')
  <form action="{{ route('password.reset.process') }}" method="POST" class="bg-white rounded-lg shadow p-6">
    @csrf
    @include('partials.guest-input', ['name' => 'email', 'label' => 'Email Terdaftar', 'type' => 'email'])
    @include('partials.guest-input', ['name' => 'password', 'label' => 'Password Baru', 'type' => 'password'])
    @include('partials.guest-input', ['name' => 'password_confirmation', 'label' => 'Konfirmasi Password Baru', 'type' => 'password'])
    <button class="w-full bg-orange-500 text-white py-2 rounded-lg font-semibold hover:bg-orange-600">Reset Password</button>
    <p class="text-sm mt-4 text-center"><a href="{{ route('login') }}" class="text-orange-500 hover:underline">Kembali ke Login</a></p>
  </form>
</div>
@endsection
