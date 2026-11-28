@extends('layouts.guest')
@section('title', 'Dashboard Pelanggan')

@section('content')
<div class="max-w-3xl mx-auto px-6 py-10">
  @include('partials.guest-alert')
  <div class="bg-white rounded-lg shadow p-6">
    <h1 class="text-2xl font-bold mb-2">Halo, {{ Auth::user()->name }}</h1>
    <p class="text-gray-600">Anda login sebagai
      <span class="font-semibold text-orange-500">{{ ucfirst(Auth::user()->role) }}</span>.
    </p>
    <p class="text-gray-500 mt-4">Halaman ini hanya bisa dibuka oleh role Pelanggan.</p>
  </div>
</div>
@endsection
