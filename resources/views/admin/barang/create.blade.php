@extends('layouts.admin')

@section('content')
<section class="section">
  <div class="section-header"><h1>Tambah Barang</h1></div>
  <div class="card">
    <form action="{{ route('barang.store') }}" method="POST" enctype="multipart/form-data">
      @csrf
      <div class="card-body">@include('admin.barang._form')</div>
      <div class="card-footer text-right">
        <a href="{{ route('barang.index') }}" class="btn btn-secondary">Batal</a>
        <button class="btn btn-primary">Simpan</button>
      </div>
    </form>
  </div>
</section>
@endsection
