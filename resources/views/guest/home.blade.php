
@extends('layouts.guest')
@section('title', 'Home')

@section('content')
<div class="max-w-5xl mx-auto px-6 py-10">
    <h1 class="text-3xl font-bold text-center">Selamat Datang di Kasbon</h1>
    <p class="text-center text-gray-500 mb-8">
        Katalog barang pecah belah dan kebutuhan Anda
    </p>

    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
        @forelse ($barangs as $b)
            <div class="bg-white rounded-lg shadow p-4">

                @if ($b->images->count() > 0)
                    <img
                        id="main-{{ $b->id }}"
                        src="{{ asset('storage/' . $b->images->first()->path) }}"
                        alt="{{ $b->nama }}"
                        class="w-full h-48 object-cover rounded-lg mb-3"
                    >

                    @if ($b->images->count() > 1)
                        <div class="flex gap-2 mb-3">
                            @foreach ($b->images as $img)
                                <img
                                    src="{{ asset('storage/' . $img->path) }}"
                                    alt="{{ $b->nama }}"
                                    class="h-14 w-14 object-cover rounded border cursor-pointer"
                                    onclick="document.getElementById('main-{{ $b->id }}').src = this.src"
                                >
                            @endforeach
                        </div>
                    @endif
                @else
                    <div class="w-full h-48 bg-gray-200 rounded-lg mb-3 flex items-center justify-center text-gray-400">
                        Belum ada gambar
                    </div>
                @endif

                <h3 class="font-bold">{{ $b->nama }}</h3>
                <p class="text-sm text-gray-500">{{ $b->kategori }}</p>
                <p class="text-orange-500 font-semibold">
                    Rp {{ number_format($b->harga_eceran, 0, ',', '.') }}
                </p>
            </div>
        @empty
            <p class="col-span-full text-center text-gray-500">
                Belum ada produk.
            </p>
        @endforelse
    </div>
</div>
@endsection
