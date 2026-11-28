@extends('layouts.admin')

@section('content')
@php
  $totalBarang    = \App\Models\Barang::count();
  $totalPelanggan = \App\Models\Pelanggan::count();
  $totalSupplier  = \App\Models\Supplier::count();
  $totalUser      = \App\Models\User::count();
  $stokMenipis    = \App\Models\Barang::where('stok', '<=', 5)->count();
@endphp

<section class="section">
  <div class="section-header">
    <h1>Dashboard Kasbon</h1>
  </div>

  @include('partials.alerts')

  <div class="row">
    <div class="col-lg-3 col-md-6 col-sm-6 col-12">
      <div class="card card-statistic-1">
        <div class="card-icon bg-primary"><i class="fas fa-box"></i></div>
        <div class="card-wrap">
          <div class="card-header"><h4>Total Barang</h4></div>
          <div class="card-body">{{ $totalBarang }}</div>
        </div>
      </div>
    </div>
    <div class="col-lg-3 col-md-6 col-sm-6 col-12">
      <div class="card card-statistic-1">
        <div class="card-icon bg-danger"><i class="fas fa-users"></i></div>
        <div class="card-wrap">
          <div class="card-header"><h4>Total Pelanggan</h4></div>
          <div class="card-body">{{ $totalPelanggan }}</div>
        </div>
      </div>
    </div>
    <div class="col-lg-3 col-md-6 col-sm-6 col-12">
      <div class="card card-statistic-1">
        <div class="card-icon bg-warning"><i class="fas fa-truck"></i></div>
        <div class="card-wrap">
          <div class="card-header"><h4>Total Supplier</h4></div>
          <div class="card-body">{{ $totalSupplier }}</div>
        </div>
      </div>
    </div>
    <div class="col-lg-3 col-md-6 col-sm-6 col-12">
      <div class="card card-statistic-1">
        <div class="card-icon bg-success"><i class="fas fa-user-cog"></i></div>
        <div class="card-wrap">
          <div class="card-header"><h4>Total User</h4></div>
          <div class="card-body">{{ $totalUser }}</div>
        </div>
      </div>
    </div>
  </div>

  <div class="card">
    <div class="card-header">
      <h4>Informasi Login</h4>
    </div>
    <div class="card-body">
      <p class="mb-1">Anda login sebagai <strong>{{ Auth::user()->name }}</strong>
        dengan role <span class="badge badge-primary">{{ ucfirst(Auth::user()->role) }}</span>.</p>
      <p class="mb-0 text-muted">Login terakhir: {{ session('last_login') }}</p>
      @if ($stokMenipis > 0)
        <div class="alert alert-warning mt-3 mb-0">
          Ada <strong>{{ $stokMenipis }}</strong> barang dengan stok menipis (5 atau kurang).
        </div>
      @endif
    </div>
  </div>
</section>
@endsection
