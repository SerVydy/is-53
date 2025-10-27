<ul class="grid md:grid-cols-2 h-full">
    <li class="flex justify-center items-center">{{ $slot }}</li>
    <li class="hidden md:flex justify-center items-center bg-gray-400">
        <img class="object-cover h-full w-full" src="{{ asset('public/maxresdefault.jpg') }}" alt="">
    </li>
</ul>
