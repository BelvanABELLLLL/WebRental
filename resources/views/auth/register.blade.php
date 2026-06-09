<x-guest-layout>
    <div class="mb-6 text-center">
        <h2 class="text-3xl font-semibold">Register</h2>
        <p class="mt-2 text-sm text-[#1b1b18]">Buat akun baru untuk meminjam barang.</p>
    </div>

    <form method="POST" action="{{ route('register') }}">
        @csrf

        <!-- Name -->
        <div>
            <x-input-label for="name" :value="__('Name')" class="text-sm font-semibold text-[#1b1b18]" />
            <x-text-input id="name" class="block mt-1 w-full border-2 border-black bg-[#FBF8D0] text-black px-3 py-2 rounded-sm" type="text" name="name" :value="old('name')" placeholder="Insert Name Here" required autofocus autocomplete="name" />
            <x-input-error :messages="$errors->get('name')" class="mt-2" />
        </div>

        <!-- Email Address -->
        <div class="mt-4">
            <x-input-label for="email" :value="__('Email')" class="text-sm font-semibold text-[#1b1b18]" />
            <x-text-input id="email" class="block mt-1 w-full border-2 border-black bg-[#FBF8D0] text-black px-3 py-2 rounded-sm" type="email" name="email" :value="old('email')" placeholder="Insert Email Here" required autocomplete="username" />
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <!-- Password -->
        <div class="mt-4">
            <x-input-label for="password" :value="__('Password')" class="text-sm font-semibold text-[#1b1b18]" />

            <x-text-input id="password" class="block mt-1 w-full border-2 border-black bg-[#FBF8D0] text-black px-3 py-2 rounded-sm"
                            type="password"
                            name="password"
                            placeholder="Insert Password Here"
                            required autocomplete="new-password" />

            <x-input-error :messages="$errors->get('password')" class="mt-2" />

            <label class="mt-2 inline-flex items-center text-sm text-[#1b1b18]">
                <input id="show_password" type="checkbox" data-toggle-password data-targets="password,password_confirmation" class="h-4 w-4 rounded border-black text-black focus:ring-black" />
                <span class="ms-2">Show Password</span>
            </label>
        </div>

        <!-- Confirm Password -->
        <div class="mt-4">
            <x-input-label for="password_confirmation" :value="__('Confirm Password')" class="text-sm font-semibold text-[#1b1b18]" />

            <x-text-input id="password_confirmation" class="block mt-1 w-full border-2 border-black bg-[#FBF8D0] text-black px-3 py-2 rounded-sm"
                            type="password"
                            name="password_confirmation" placeholder="Confirm Password Here" required autocomplete="new-password" />

            <x-input-error :messages="$errors->get('password_confirmation')" class="mt-2" />
        </div>

        <div class="flex flex-col gap-3 mt-6">
            <a class="text-sm underline text-[#1b1b18] hover:text-black" href="{{ route('login') }}">
                {{ __('Already registered?') }}
            </a>

            <x-primary-button class="w-full">
                {{ __('Register') }}
            </x-primary-button>
        </div>
    </form>
</x-guest-layout>
