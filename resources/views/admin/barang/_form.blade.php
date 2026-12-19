
@php
  $fields = [
    'nama' => 'Nama Barang',
    'kategori' => 'Kategori',
    'harga_eceran' => 'Harga Eceran',
    'harga_grosir' => 'Harga Grosir',
    'stok' => 'Stok',
  ];
@endphp

@foreach ($fields as $name => $label)
  <div class="form-group">
    <label>{{ $label }}</label>
    <input type="{{ in_array($name, ['harga_eceran', 'harga_grosir', 'stok']) ? 'number' : 'text' }}"
           name="{{ $name }}"
           class="form-control @error($name) is-invalid @enderror"
           value="{{ old($name, $barang->$name ?? '') }}">
    @error($name)
      <div class="invalid-feedback">{{ $message }}</div>
    @enderror
  </div>
@endforeach

<div class="form-group">
  <label>Gambar Produk (boleh lebih dari satu)</label>
  <input type="file" name="images[]" multiple accept="image/*"
         class="form-control @error('images') is-invalid @enderror @error('images.*') is-invalid @enderror">

  <small class="form-text text-muted">
    Maksimal 5 gambar, 2 MB per gambar (jpg, png, webp).
  </small>

  @error('images')
    <div class="text-danger">{{ $message }}</div>
  @enderror

  @error('images.*')
    <div class="text-danger">{{ $message }}</div>
  @enderror
</div>

@isset($barang)
  @if ($barang->images->count())
    <div class="form-group">
      <label>Gambar saat ini (centang untuk menghapus)</label>

      <div class="d-flex flex-wrap">
        @foreach ($barang->images as $img)
          <label class="mr-3 text-center">
            <img src="{{ asset('storage/' . $img->path) }}"
                 width="90"
                 class="d-block mb-1 rounded"
                 alt="Gambar">

            <input type="checkbox" name="hapus_gambar[]" value="{{ $img->id }}">
            Hapus
          </label>
        @endforeach
      </div>
    </div>
  @endif
@endisset
