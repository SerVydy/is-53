<!DOCTYPE html>
<html lang="en">
<head>
   <meta charset="UTF-8">
   <meta name="viewport" content="width=device-width, initial-scale=1.0">
   <title>{{ $title }}</title>
   <script src="{{ asset('public/tailwindcss.js') }}"></script>
</head>
<body class="flex flex-col h-screen">
    @if (session()->has('success'))
        <div class="bg-green-400 text-center py-2">
            {{ session()->get('success') }}
        </div>
    @endif
    @if (session()->has('error'))
        <div class="bg-red-200 text-center py-2">
            {{ session()->get('error') }}
        </div>
    @endif
   <header class="flex justify-between py-2 px-8 border-b border-b-gray-200">
      <x-link href="{{ route('home') }}">Home</x-link>
      <nav>
         <x-link href="">Dashboard</x-link>
      </nav>
      <ul class="flex gap-x-4">
        @guest
            <li><x-link href="{{ route('register') }}">Register</x-link></li>
            <li><x-link href="{{ route('login.index') }}">Login</x-link></li>
        @endguest
        @auth
            <li><x-link href="{{ route('logout') }}">Exit</x-link></li>
        @endauth
      </ul>
   </header>
   <main class="flex-grow p-8">
      {{ $slot }}
   </main>
   <footer class="text-center py-2 px-8 border-t border-t-gray-200">
        <span>footer</span>

   </footer>
</body>
</html>
