<x-layout>
    <x-slot:title>register</x-slot:title>
    <x-section>
        <x-slot:title>register</x-slot:title>
        <x-two>
            <form action="" class="grid gap-y-4 border border-gray-200 w-full md:w-1/2 p-8">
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
                <x-divform>
                    <x-label>fio</x-label>
                    <x-input type="text" name="fio"/>
                    @error('fio')
                        <x-error>{{ $message }}</x-error>
                    @enderror
                </x-divform>
                <x-divform>
                    <x-label>email</x-label>
                    <x-input type="email" name="email"/>
                    @error('email')
                        <x-error>{{ $message }}</x-error>
                    @enderror
                </x-divform>
                <x-divform>
                    <x-label>phone</x-label>
                    <x-input type="tel" name="phone"/>
                    @error('phone')
                        <x-error>{{ $message }}</x-error>
                    @enderror
                </x-divform>
                <x-btnform>Register</x-btnform>
                <div class="justify-self-end">
                    <span>Есть регистрация</span>
                    <x-link href="{{ route('login.index') }}">Войти</x-link>
                </div>

            </form>

            <x-slot:title>register</x-slot>
        </x-two>
    </x-section>
</x-layout>
