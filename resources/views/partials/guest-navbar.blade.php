<nav class="bg-white shadow-md py-4 px-6 flex justify-between items-center">
  <a href="{{ route('home') }}"><img src="{{ asset('images/logo.png') }}" alt="Logo Kasbon" class="h-10"></a>
  <div class="flex items-center space-x-4 font-semibold text-gray-600">
    <a href="{{ route('home') }}" class="hover:text-orange-500">Home</a>

    @if (Auth::check())
      @if (Auth::user()->photo)
        <img src="{{ asset('storage/' . Auth::user()->photo) }}" alt="Foto"
             class="w-9 h-9 rounded-full object-cover">
      @endif
      <span class="text-sm bg-orange-100 text-orange-600 px-3 py-1 rounded-full">
        {{ Auth::user()->name }} | {{ ucfirst(Auth::user()->role) }}
      </span>
      <a href="{{ Auth::user()->role === 'admin' ? route('dashboard') : route('pelanggan.dashboard') }}" class="hover:text-orange-500">Dashboard</a>
      <a href="{{ route('profile.edit') }}" class="hover:text-orange-500">Profil</a>
      <form action="{{ route('logout') }}" method="POST" class="inline">
        @csrf
        <button class="text-red-600 hover:underline">Logout</button>
      </form>
    @else
      <a href="{{ route('login') }}" class="hover:text-orange-500">Login</a>
      <a href="{{ route('register') }}" class="bg-orange-500 text-white px-4 py-2 rounded-lg hover:bg-orange-600">Register</a>
    @endif
  </div>
</nav>
