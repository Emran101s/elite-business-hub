<x-layouts.base title="Sign in">
    <main class="grid min-h-screen place-items-center p-4">
        <div class="w-full max-w-sm overflow-hidden rounded-shell bg-white shadow-2xl">
            <x-ui.dark-card-header eyebrow="ORBIT / ACCESS">Sign in to the control room</x-ui.dark-card-header>

            <div class="p-6">
                <x-ui.brand />

                <form method="POST" action="{{ route('login') }}" class="mt-6 space-y-4 text-sm">
                    @csrf
                    <div>
                        <label for="email" class="mb-1 block text-xs font-semibold">Email</label>
                        <input id="email" name="email" type="email" value="{{ old('email') }}" required autofocus autocomplete="username"
                               class="w-full rounded-xl border border-line px-3 py-2" @error('email') aria-invalid="true" aria-describedby="email-error" @enderror>
                        @error('email')
                            <p id="email-error" class="mt-1 text-xs text-rose-700" role="alert">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="password" class="mb-1 block text-xs font-semibold">Password</label>
                        <input id="password" name="password" type="password" required autocomplete="current-password"
                               class="w-full rounded-xl border border-line px-3 py-2">
                        @error('password')
                            <p class="mt-1 text-xs text-rose-700" role="alert">{{ $message }}</p>
                        @enderror
                    </div>

                    <label class="flex items-center gap-2 text-xs">
                        <input type="checkbox" name="remember" value="1" class="accent-navy"> Keep me signed in
                    </label>

                    <button type="submit" class="w-full rounded-xl bg-gold px-4 py-3 text-xs font-bold text-navy hover:brightness-95">Sign in</button>
                </form>
            </div>
        </div>
    </main>
</x-layouts.base>
