<x-admin-auth-layout
    title="Reset admin password — Unique Equity Markets"
    badge="PASSWORD RECOVERY"
    heading="Forgot password?"
    subheading="Enter your administrator email and we'll send you a secure reset link."
>

    <form action="{{ route('admin.password.email') }}" method="post" class="space-y-4">
        @csrf
        <div>
            <label for="email" class="mb-1.5 block text-xs font-medium text-white/50">Email</label>
            <div class="flex items-center rounded-2xl bg-white/5 px-4 ring-1 ring-white/10 focus-within:ring-brand-bright">
                <svg class="h-4 w-4 text-white/30" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M3 7l9 6 9-6M4 5h16a1 1 0 011 1v12a1 1 0 01-1 1H4a1 1 0 01-1-1V6a1 1 0 011-1z"/></svg>
                <input id="email" name="email" type="email" required autofocus value="{{ old('email') }}" placeholder="admin@uniqueequitymarkets.com" class="w-full bg-transparent py-3 pl-2 text-sm text-white outline-none">
            </div>
            @error('email')<p class="mt-1.5 text-xs text-rose-400">{{ $message }}</p>@enderror
        </div>
        <button type="submit" class="btn-glow w-full rounded-2xl py-3.5 text-base font-bold text-white">Send reset link</button>
    </form>

    <x-slot:footer>
        <p class="mt-6 text-center text-sm text-white/55">
            Remembered it? <a href="{{ route('admin.login') }}" class="font-semibold text-brand-bright hover:underline">Back to sign in</a>
        </p>
    </x-slot:footer>

</x-admin-auth-layout>
