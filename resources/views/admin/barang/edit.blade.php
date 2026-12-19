@extends('layouts.admin')

@section('content')
<section class="section">
  <div class="section-header"><h1>Edit Barang</h1></div>
  <div class="card">
    <form action="{{ route('barang.update', $barang) }}" method="POST" enctype="multipart/form-data">
      @csrf @method('PUT')
      <div class="card-body">@include('admin.barang._form')</div>
      <div class="card-footer text-right">
        <a href="{{ route('barang.index') }}" class="btn btn-secondary">Batal</a>
        <button class="btn btn-primary">Perbarui</button>
      </div>
    </form>
  </div>
</section>
@endsection
