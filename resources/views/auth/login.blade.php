<x-layouts.app title="Login">

    <div class="w-full max-w-md mx-auto my-8 bg-white border border-gray-200 rounded-lg shadow-sm p-6 sm:p-8">

        <h1 class="text-2xl font-bold text-gray-900 text-center mb-6">
            Login
        </h1>

        <form method="POST" action="{{ route('login') }}">
            @csrf

            <x-form-input
                name="email"
                label="Email"
                type="email"
                autocomplete="email"
                required />

            <div class="mb-4">

                <label for="password" class="block mb-2 text-sm font-medium text-gray-700">
                    Password
                </label>

                <input type="password"
                       id="password"
                       name="password"
                       autocomplete="current-password"
                       required
                       class="block w-full rounded-md border border-gray-300 bg-white px-3 py-2 shadow-sm focus:border-blue-500 focus:ring-2 focus:ring-blue-200 focus:outline-none">

                @error('password')
                    <p class="mt-1 text-sm text-red-600">
                        {{ $message }}
                    </p>
                @enderror

            </div>

            <button type="submit" class="w-full bg-blue-600 text-white px-4 py-2 rounded-md hover:bg-blue-700 cursor-pointer transition">
                Login
            </button>

        </form>

        <p class="mt-6 text-center text-sm text-gray-600">
            Don't have an account?
            <a href="{{ route('register') }}" class="font-medium text-blue-600 hover:underline">
                Register
            </a>
        </p>

    </div>

</x-layouts.app>
