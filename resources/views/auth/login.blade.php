<x-guest-layout>
    <!-- Session Status -->
    <x-auth-session-status class="mb-4" :status="session('status')" />

    <form method="POST" action="{{ route('login') }}" class="space-y-5">
        @csrf

        <!-- Email Address -->
        <div class="space-y-2">
            <label for="email" class="text-sm font-semibold text-gray-700 ml-1">Email</label>
            <div class="relative group">
                <div
                    class="absolute inset-y-0 left-0 pl-5 flex items-center pointer-events-none transition-colors group-focus-within:text-[#3a70c5] text-gray-400">
                    <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M16 12a4 4 0 10-8 0 4 4 0 008 0zm0 0v1.5a2.5 2.5 0 005 0V12a9 9 0 10-9 9m4.5-1.206a8.959 8.959 0 01-4.5 1.207" />
                    </svg>
                </div>
                <!-- Gen Z Style: Thick borders, large rounding -->
                <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus
                    autocomplete="username"
                    class="w-full pl-12 pr-5 py-4 border-2 border-gray-100 bg-gray-50 text-gray-900 rounded-2xl focus:ring-0 focus:border-[#3a70c5] focus:bg-white transition-all font-medium placeholder-gray-400"
                    placeholder="name@milenialnews.com">
            </div>
            <x-input-error :messages="$errors->get('email')" class="mt-2 text-xs text-red-500 font-medium ml-1" />
        </div>

        <!-- Password -->
        <div class="space-y-2">
            <label for="password" class="text-sm font-semibold text-gray-700 ml-1">Password</label>
            <div class="relative group">
                <div
                    class="absolute inset-y-0 left-0 pl-5 flex items-center pointer-events-none transition-colors group-focus-within:text-[#3a70c5] text-gray-400">
                    <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" />
                    </svg>
                </div>
                <input id="password" type="password" name="password" required autocomplete="current-password"
                    class="w-full pl-12 pr-5 py-4 border-2 border-gray-100 bg-gray-50 text-gray-900 rounded-2xl focus:ring-0 focus:border-[#3a70c5] focus:bg-white transition-all font-medium placeholder-gray-400"
                    placeholder="••••••••">
            </div>
            <x-input-error :messages="$errors->get('password')" class="mt-2 text-xs text-red-500 font-medium ml-1" />
        </div>

        <!-- Remember Me & Forgot Password -->
        <div class="flex items-center justify-between pt-2">
            <label for="remember_me" class="inline-flex items-center cursor-pointer group">
                <div class="relative flex items-center">
                    <input id="remember_me" type="checkbox" name="remember"
                        class="peer w-5 h-5 rounded-lg border-2 border-gray-300 text-[#3a70c5] focus:ring-[#3a70c5] focus:ring-offset-0 transition-all cursor-pointer">
                </div>
                <span
                    class="ml-2 text-sm text-gray-500 font-medium group-hover:text-gray-700 transition-colors">Remember
                    me</span>
            </label>

            @if (Route::has('password.request'))
                <a class="text-sm text-[#3a70c5] hover:text-indigo-800 font-bold hover:underline decoration-2 underline-offset-4 transition-all"
                    href="{{ route('password.request') }}">
                    Forgot info?
                </a>
            @endif
        </div>

        <!-- Login Button -->
        <button type="submit"
            class="w-full py-4 px-6 bg-black hover:bg-gray-900 text-white font-bold rounded-2xl shadow-lg hover:shadow-xl transition-all transform hover:-translate-y-0.5 active:translate-y-0 active:scale-95 text-lg">
            Let's Go 🚀
        </button>
    </form>
</x-guest-layout>