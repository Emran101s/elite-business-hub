<x-layouts.base title="Sign in">
    <main class="grid min-h-screen place-items-center p-4">
        <div class="w-full max-w-sm overflow-hidden rounded-shell bg-white shadow-float">
            <div class="p-8">
                <x-ui.brand />
                <div class="mt-6 text-[10px] font-semibold tracking-[0.16em] text-accent-strong">ORBIT / ACCESS</div>
                <h1 class="mt-1 text-2xl font-bold tracking-tight">Sign in to the control room</h1>

                <form method="POST" action="{{ route('login') }}" class="mt-6 space-y-4 text-sm">
                    @csrf
                    <div>
                        <label for="email" class="mb-1 block text-xs font-semibold">Email</label>
                        <input id="email" name="email" type="email" value="{{ old('email') }}" required autofocus autocomplete="username"
                               class="w-full rounded-xl border border-line bg-canvas px-3 py-2.5" @error('email') aria-invalid="true" aria-describedby="email-error" @enderror>
                        @error('email')
                            <p id="email-error" class="mt-1 text-xs text-rose-700" role="alert">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="password" class="mb-1 block text-xs font-semibold">Password</label>
                        <input id="password" name="password" type="password" required autocomplete="current-password"
                               class="w-full rounded-xl border border-line bg-canvas px-3 py-2.5">
                        @error('password')
                            <p class="mt-1 text-xs text-rose-700" role="alert">{{ $message }}</p>
                        @enderror
                    </div>

                    <label class="flex items-center gap-2 text-xs">
                        <input type="checkbox" name="remember" value="1" class="accent-accent"> Keep me signed in
                    </label>

                    <button type="submit" class="w-full rounded-full bg-dark px-4 py-3 text-xs font-bold text-white transition-colors hover:bg-accent">Sign in</button>
                </form>
            </div>
        </div>
    </main>
</x-layouts.base>
