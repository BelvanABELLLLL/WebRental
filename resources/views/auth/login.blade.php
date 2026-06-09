<x-guest-layout>
    <div class="min-h-screen bg-white px-4 py-10 sm:px-6 lg:px-8">
        <div class="mx-auto w-full max-w-md rounded-3xl border-2 border-black bg-white p-8 shadow-md">
            <div class="mb-6 text-center">
                <h2 class="text-2xl font-bold text-[#1b1b18]">
                    Login
                </h2>
            </div>

            <x-auth-session-status class="mb-4" :status="session('status')" />

            <form method="POST" action="{{ route('login') }}">
                @csrf

                <div>
                    <x-input-label
                        for="email"
                        :value="__('Email')"
                        class="text-sm font-semibold text-[#1b1b18]"
                    />

                    <x-text-input
                        id="email"
                        class="block mt-1 w-full border-2 border-black bg-white text-black"
                        type="email"
                        name="email"
                        placeholder="Insert Email Here"
                        :value="old('email')"
                        required
                        autofocus
                        autocomplete="username"
                    />

                    <x-input-error :messages="$errors->get('email')" class="mt-2" />
                </div>

                <div class="mt-4">
                    <x-input-label
                        for="password"
                        :value="__('Password')"
                        class="text-sm font-semibold text-[#1b1b18]"
                    />

                    <x-text-input
                        id="password"
                        class="block mt-1 w-full border-2 border-black bg-white text-black"
                        type="password"
                        name="password"
                        placeholder="Insert Password Here"
                        required
                        autocomplete="current-password"
                    />

                    <x-input-error :messages="$errors->get('password')" class="mt-2" />

                    <label class="mt-2 inline-flex items-center text-sm">
                        <input
                            id="show_password"
                            type="checkbox"
                            data-toggle-password
                            data-targets="password"
                            class="h-4 w-4 border-black"
                        >
                        <span class="ms-2">Show Password</span>
                    </label>
                </div>

                <div class="mt-6">
                    <button
                        type="submit"
                        class="w-full border-2 border-black bg-white py-2 font-bold hover:bg-gray-100"
                    >
                        Login
                    </button>
                </div>
            </form>
        </div>
    </div>
</x-guest-layout>
