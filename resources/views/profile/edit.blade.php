@extends('layouts.guest')
@section('title', 'Profil Saya')

@section('content')
<div class="max-w-md mx-auto px-6 py-10">
  <h1 class="text-2xl font-bold mb-6 text-center">Profil Saya</h1>
  @include('partials.guest-alert')
  <div class="bg-white rounded-lg shadow p-6 text-center">
    @if (Auth::user()->photo)
      <img src="{{ asset('storage/' . Auth::user()->photo) }}" alt="Foto profil"
           class="w-32 h-32 rounded-full object-cover mx-auto mb-3">
    @else
      <div class="w-32 h-32 rounded-full bg-orange-100 text-orange-500 text-4xl font-bold flex items-center justify-center mx-auto mb-3">
        {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
      </div>
    @endif
    <h2 class="font-bold">{{ Auth::user()->name }}</h2>
    <p class="text-gray-500 mb-4">{{ Auth::user()->email }} | {{ ucfirst(Auth::user()->role) }}</p>

    <form action="{{ route('profile.update') }}" method="POST" enctype="multipart/form-data" class="text-left">
      @csrf
      <label class="block font-semibold mb-1">Ganti Foto Profil</label>
      <input type="file" name="photo" accept="image/*"
             class="w-full border rounded-lg px-3 py-2 @error('photo') border-red-500 @enderror">
      @error('photo')<p class="text-red-600 text-sm mt-1">{{ $message }}</p>@enderror
      <button class="w-full bg-orange-500 text-white py-2 rounded-lg font-semibold mt-4 hover:bg-orange-600">Simpan Foto</button>
    </form>
  </div>
</div>
@endsection
