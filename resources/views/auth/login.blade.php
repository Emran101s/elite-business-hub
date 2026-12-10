<x-layouts.base title="Sign in" description="Sign in to the ORBIT event control room.">
    <main class="relative grid min-h-screen place-items-center overflow-hidden bg-dark bg-cover bg-center p-4" style="background-image: url('{{ asset('brand/constellation-night.svg') }}')">
        <div class="pointer-events-none absolute -top-40 -right-32 size-[28rem] rounded-full bg-accent/30 blur-3xl" aria-hidden="true"></div>
        <div class="pointer-events-none absolute -bottom-48 -left-32 size-[28rem] rounded-full bg-beam/15 blur-3xl" aria-hidden="true"></div>

        <div class="relative w-full max-w-md rounded-shell bg-white p-8 shadow-float sm:p-10">
            <x-ui.brand />
            <div class="mt-8 text-[10px] font-semibold tracking-[0.16em] text-accent-strong">ORBIT / ACCESS</div>
            <h1 class="mt-1 text-3xl leading-tight font-extrabold tracking-tight text-balance">Sign in to the control room<span class="text-accent">.</span></h1>

            <form method="POST" action="{{ route('login') }}" class="mt-7 space-y-4 text-sm">
                @csrf
                @if ($errors->any())
                    <p class="rounded-2xl bg-rose-50 px-4 py-3 text-xs text-rose-700" role="alert">{{ implode(" ", array_unique($errors->all())) }}</p>
                @endif

                <div>
                    <label for="email" class="mb-1.5 block text-[11px] font-semibold tracking-wide text-slate-600">Email</label>
                    <input id="email" name="email" type="email" value="{{ old('email') }}" required autofocus autocomplete="username"
                           class="control !rounded-full !px-5 !py-3" @error('email') aria-invalid="true" @enderror>
                </div>

                <div>
                    <label for="password" class="mb-1.5 block text-[11px] font-semibold tracking-wide text-slate-600">Password</label>
                    <input id="password" name="password" type="password" required autocomplete="current-password"
                           class="control !rounded-full !px-5 !py-3" @error('password') aria-invalid="true" @enderror>
                </div>

                <label class="flex items-center gap-2.5 text-xs text-slate-600">
                    <input type="checkbox" name="remember" value="1" class="size-4 rounded accent-accent"> Keep me signed in
                </label>

                <button type="submit" class="flex w-full items-center justify-center gap-2 rounded-full bg-dark px-4 py-3.5 text-xs font-bold text-white transition-colors hover:bg-accent-strong">
                    Sign in {{ svg('lucide-arrow-right', 'size-4', ['aria-hidden' => 'true']) }}
                </button>
            </form>
        </div>
    </main>
</x-layouts.base>
