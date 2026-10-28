@props([
    'title' => 'Unique Equity Markets — Invest in Crypto, Tesla, Stocks & Forex',
    'description' => 'Unique Equity Markets is the modern wealth platform to invest in crypto, Tesla & global stocks, real estate and trade forex — all from one secure, professional dashboard.',
])

<!DOCTYPE html>
<html lang="en" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $title }}</title>
    <meta name="description" content="{{ $description }}">
    <link rel="icon" href="/favicon.svg" type="image/svg+xml">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @include('partials.smartsupp')
</head>
<body class="bg-ink-950 text-white font-sans antialiased overflow-x-hidden">

    {{-- Scroll progress bar --}}
    <div id="scroll-progress"></div>

    {{-- Living moving background (each layer wrapped so mouse-parallax composes with its CSS drift) --}}
    <div class="pointer-events-none fixed inset-0 -z-10 overflow-hidden">
        {{-- swirling gradient mesh --}}
        <div class="absolute inset-0" data-parallax="18"><div class="bg-mesh opacity-70"></div></div>

        {{-- drifting aurora orbs --}}
        <div class="absolute inset-0" data-parallax="34"><div class="bg-orb -top-40 -left-40 h-[40rem] w-[40rem] bg-brand/25" style="animation:drift-a 26s ease-in-out infinite"></div></div>
        <div class="absolute inset-0" data-parallax="46"><div class="bg-orb top-1/3 -right-40 h-[36rem] w-[36rem] bg-violet/25" style="animation:drift-b 32s ease-in-out infinite;animation-delay:1.2s"></div></div>
        <div class="absolute inset-0" data-parallax="26"><div class="bg-orb bottom-0 left-1/3 h-[32rem] w-[32rem] bg-emerald/15" style="animation:drift-a 38s ease-in-out infinite reverse;animation-delay:2.4s"></div></div>

        {{-- floating wireframe shapes --}}
        <div class="absolute inset-0" data-parallax="60"><div class="bg-shape bg-shape--squircle left-[8%] top-[18%] h-24 w-24" style="--r:-8deg;animation-delay:.4s"></div></div>
        <div class="absolute inset-0" data-parallax="72"><div class="bg-shape bg-shape--ring right-[12%] top-[26%] h-16 w-16" style="--r:12deg;animation-duration:18s"></div></div>
        <div class="absolute inset-0" data-parallax="90"><div class="bg-shape bg-shape--squircle left-[20%] bottom-[16%] h-14 w-14" style="--r:20deg;animation-duration:12s;animation-delay:1.1s"></div></div>
        <div class="absolute inset-0" data-parallax="54"><div class="bg-shape bg-shape--ring right-[24%] bottom-[22%] h-20 w-20" style="--r:-14deg;animation-duration:16s;animation-delay:.7s"></div></div>

        {{-- sweeping light beam --}}
        <div class="bg-beam"></div>
    </div>

    @include('partials.navbar')

    <main>
        {{ $slot }}
    </main>

    @include('partials.footer')
    @include('partials.translator')
    @include('partials.toasts')

</body>
</html>
