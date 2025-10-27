<x-layout>
   <x-slot:title>Dashboard</x-slot>

   <x-section>
        <x-slot:title>dashboard {{ auth()->user()->login }}</x-slot:title>

        <ul class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
            @foreach ($applications as $application)
                <li class="shadow-md p-4 hover:scale-105 transition duration-700 cursor-pointer">
                    <ul>
                        <li>{{ $application->name }}</li>
                        <li>{{ $application->payment }}</li>
                        <li>{{ $application->date_start_at->format('d.m.Y') }}</li>
                    </ul>
                </li>
            @endforeach
        </ul>
        
   </x-section>

</x-layout>
