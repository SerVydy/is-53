<ul class="grid md:grid-cols-2 h-full">
    <li class="flex justify-center items-center">{{ $slot }}</li>
    <li class="hidden md:flex justify-center items-center bg-gray-400">
        <span class="text-6xl uppercase font-bold text-gray-300">{{ $title }}</span>
    </li>
</ul>
