
@extends('layouts.guest')
@section('title', 'Login')

@section('content')
<div class="max-w-md mx-auto px-6 py-10">
    <h1 class="text-2xl font-bold mb-6 text-center">Login</h1>

    @include('partials.guest-alert')

    <form action="{{ route('login.process') }}" method="POST" class="bg-white rounded-lg shadow p-6">
        @csrf

        @include('partials.guest-input', ['name' => 'email', 'label' => 'Email', 'type' => 'email'])
        @include('partials.guest-input', ['name' => 'password', 'label' => 'Password', 'type' => 'password'])

        <label class="flex items-center mb-4 text-sm">
            <input type="checkbox" name="remember" value="1" class="mr-2">
            Remember me
        </label>

        <button class="w-full bg-orange-500 text-white py-2 rounded-lg font-semibold hover:bg-orange-600">
            Login
        </button>

        <div class="flex justify-between text-sm mt-4">
            <a href="{{ route('password.request') }}" class="text-orange-500 hover:underline">
                Lupa password?
            </a>

            <a href="{{ route('register') }}" class="text-orange-500 hover:underline">
                Belum punya akun? Register
            </a>
        </div>

        <div class="flex items-center my-5">
            <div class="flex-1 border-t border-gray-300"></div>
            <span class="px-3 text-sm text-gray-500">ATAU</span>
            <div class="flex-1 border-t border-gray-300"></div>
        </div>

        <a href="{{ route('redirect.google') }}"
           class="w-full flex justify-center items-center border border-gray-300 text-gray-700 py-2 rounded-lg font-semibold hover:bg-gray-100">
            Login with Google
        </a>
    </form>
</div>
@endsection
