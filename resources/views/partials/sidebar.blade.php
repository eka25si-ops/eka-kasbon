@php
  $menus = [
    ['header' => 'Utama'],
    ['label' => 'Dashboard', 'icon' => 'fa-fire', 'route' => 'dashboard', 'pattern' => 'admin'],
    ['header' => 'Data'],
    ['label' => 'Barang', 'icon' => 'fa-box', 'route' => 'barang.index', 'pattern' => 'admin/barang*'],
    ['label' => 'Pelanggan', 'icon' => 'fa-users', 'route' => 'pelanggan.index', 'pattern' => 'admin/pelanggan*'],
    ['label' => 'Supplier', 'icon' => 'fa-truck', 'route' => 'supplier.index', 'pattern' => 'admin/supplier*'],
    ['label' => 'User', 'icon' => 'fa-user-cog', 'route' => 'user.index', 'pattern' => 'admin/user*'],
    ['header' => 'Transaksi'],
    ['label' => 'Penjualan', 'icon' => 'fa-shopping-cart', 'route' => null],
    ['label' => 'Utang dan Cicilan', 'icon' => 'fa-hand-holding-usd', 'route' => 'utang.index', 'pattern' => 'admin/utang*'],
    ['label' => 'Barang Pecah', 'icon' => 'fa-exclamation-triangle', 'route' => null],
    ['header' => 'Laporan'],
    ['label' => 'Laporan', 'icon' => 'fa-chart-line', 'route' => null],
  ];
@endphp

<ul class="sidebar-menu">
  @foreach ($menus as $m)
    @if (isset($m['header']))
      <li class="menu-header">{{ $m['header'] }}</li>
    @else
      <li class="{{ !empty($m['pattern']) && request()->is($m['pattern']) ? 'active' : '' }}">
        <a class="nav-link" href="{{ $m['route'] ? route($m['route']) : '#' }}">
          <i class="fas {{ $m['icon'] }}"></i> <span>{{ $m['label'] }}</span>
        </a>
      </li>
    @endif
  @endforeach
</ul>

<div class="mt-4 mb-4 p-3 hide-sidebar-mini">
  <div class="text-center mb-3">
    @if (Auth::user()->photo)
      <img src="{{ asset('storage/' . Auth::user()->photo) }}" class="rounded-circle mb-2"
           width="64" height="64" style="object-fit:cover" alt="Foto">
    @endif
    <div class="font-weight-bold">{{ Auth::user()->name }}</div>
    <span class="badge badge-primary">{{ ucfirst(Auth::user()->role) }}</span>
    <small class="text-muted d-block mt-1">Login terakhir: {{ session('last_login') }}</small>
  </div>
  <a href="{{ route('profile.edit') }}" class="btn btn-light btn-sm btn-block mb-2">Profil Saya</a>
  <form action="{{ route('logout') }}" method="POST">
    @csrf
    <button class="btn btn-danger btn-block">Logout</button>
  </form>
</div>
