<x-layout>
    <x-slot:title>Login</x-slot:title>
    <x-section>
        <x-slot:title>login</x-slot:title>
        <x-two>
            <form action="{{ route('login.store') }}" class="grid gap-y-4 border border-gray-200 w-full md:w-1/2 p-8" method="POST">
                @csrf
                <x-divform>
                    <x-label>Login</x-label>
                    <x-input type="text" name="login"/>
                    @error('login')
                        <x-error>{{ $message }}</x-error>
                    @enderror

                </x-divform>
                <x-divform>
                    <x-label>password</x-label>
                    <x-input type="password" name="password"/>
                    @error('password')
                        <x-error>{{ $message }}</x-error>
                    @enderror
                </x-divform>
                <x-btnform>Login</x-btnform>
                <div class="justify-self-end">
                    <span>Нет логина</span>
                    <x-link href="{{ route('register') }}">Регистрация</x-link>
                </div>

            </form>

            <x-slot:title>login</x-slot>
        </x-two>
    </x-section>
</x-layout>
