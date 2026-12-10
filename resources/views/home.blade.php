@extends('layouts.app')

@section('content')
    <section class="border-b border-neutral-200 bg-[linear-gradient(to_right,#f0f0f0_1px,transparent_1px),linear-gradient(to_bottom,#f0f0f0_1px,transparent_1px)] bg-[size:40px_40px] bg-center px-6 py-20 text-center md:py-24">
        <p class="mx-auto mb-8 w-fit border border-neutral-300 bg-white px-3 py-1 font-mono text-xs text-neutral-600">{{ __('Community parts guide · starting with Quatt') }}</p>
        <h1 class="mx-auto max-w-4xl text-5xl font-semibold tracking-[-0.035em] text-balance md:text-7xl">{{ __("Know what's inside your heat pump. And where to get the part.") }}</h1>
        <p class="mx-auto mt-6 max-w-xl text-lg text-neutral-600">{{ __('Choose your model, view a diagram of its main parts, and find shops that sell them, recommended and verified by other owners.') }}</p>
        <a href="#models" class="bg-primary px-5 py-3 text-sm font-medium text-white mt-10 inline-block hover:bg-primary/90">{{ __('Find your model') }}</a>

        <svg viewBox="0 0 520 380" class="mx-auto mt-16 w-full max-w-md" fill="none" stroke="currentColor" aria-label="{{ __('Line drawing of an outdoor unit with numbered parts') }}">
            <g stroke-width="1.5">
                <rect x="70" y="60" width="380" height="250" rx="14"/>
                <circle cx="200" cy="185" r="100"/>
                <circle cx="200" cy="185" r="72" stroke-opacity=".4"/>
                <circle cx="200" cy="185" r="44" stroke-opacity=".4"/>
                <circle cx="200" cy="185" r="14"/>
                <path d="M200 171c20-40 50-45 60-30M214 185c40 20 45 50 30 60M200 199c-20 40-50 45-60 30M186 185c-40-20-45-50-30-60" stroke-opacity=".6"/>
                <path d="M335 60v250"/>
                <rect x="350" y="80" width="84" height="44" rx="3"/>
                <rect x="360" y="190" width="64" height="90" rx="30"/>
                <path d="M90 310v14h40v-14M390 310v14h40v-14"/>
            </g>
            <g stroke-width="0.8" stroke-dasharray="3 3" class="text-neutral-400">
                <path d="M70 345h380M70 338v14M450 338v14"/>
                <path d="M482 60v250M475 60h14M475 310h14"/>
            </g>
            <g stroke-width="1" class="text-primary">
                <path d="M200 185L40 40M392 102L470 24M392 235L500 120M290 120l-60 -96"/>
            </g>
            <g font-family="Geist Mono" font-size="13" text-anchor="middle" stroke="none">
                <circle cx="28" cy="28" r="14" class="fill-primary"/>
                <text x="28" y="33" fill="#fff">1</text>
                <circle cx="230" cy="20" r="14" class="fill-primary"/>
                <text x="230" y="25" fill="#fff">2</text>
                <circle cx="478" cy="18" r="14" class="fill-primary"/>
                <text x="478" y="23" fill="#fff">3</text>
                <circle cx="500" cy="110" r="14" class="fill-primary"/>
                <text x="500" y="115" fill="#fff">4</text>
            </g>
        </svg>

        <p class="mt-4 text-sm text-neutral-500">{{ __("Every model has a diagram like this. Tap a number to see the part.") }}</p>
    </section>

    <section id="models" class="mx-auto max-w-6xl px-6 py-20">
        <p class="font-mono text-xs text-neutral-500">Quatt</p>
        <h2 class="mt-2 text-3xl font-semibold tracking-tight">{{ __('Pick your model') }}</h2>
        <p class="mt-2 text-neutral-600">{{ __("Select the hardware version shown on your unit's label.") }}</p>

        <div class="mt-10 grid border-t border-l border-neutral-200 md:grid-cols-3">
            <a href="/quatt/v1" class="group border-r border-b border-neutral-200 p-6 hover:bg-neutral-50">
                <span class="font-mono text-xs text-neutral-500">v1 · {{ __('Outdoor unit') }}</span>
                <svg viewBox="0 0 240 150" class="my-6 w-full text-neutral-400 group-hover:text-primary" fill="none" stroke="currentColor" stroke-width="1.2">
                    <clipPath id="v1-panel">
                        <rect x="30" y="14" width="180" height="114" rx="6"/>
                    </clipPath>
                    <rect x="30" y="14" width="180" height="114" rx="6"/>
                    <path d="M30 59.9H125C142 59.9 148 55.4 168 55.4H210M30 54.8H125C142 54.8 148 50.8 168 50.8H210M30 49.7H125C142 49.7 148 46.2 168 46.2H210M30 44.6H125C142 44.6 148 41.6 168 41.6H210M30 39.5H125C142 39.5 148 37.0 168 37.0H210M30 34.4H125C142 34.4 148 32.4 168 32.4H210M30 29.3H125C142 29.3 148 27.8 168 27.8H210M30 24.2H125C142 24.2 148 23.2 168 23.2H210M30 19.1H125C142 19.1 148 18.6 168 18.6H210M30 73.9H125C142 73.9 148 80.3 168 80.3H210M30 78.8H125C142 78.8 148 84.7 168 84.7H210M30 83.8H125C142 83.8 148 89.0 168 89.0H210M30 88.7H125C142 88.7 148 93.3 168 93.3H210M30 93.6H125C142 93.6 148 97.7 168 97.7H210M30 98.5H125C142 98.5 148 102.0 168 102.0H210M30 103.4H125C142 103.4 148 106.3 168 106.3H210M30 108.3H125C142 108.3 148 110.7 168 110.7H210M30 113.2H125C142 113.2 148 115.0 168 115.0H210M30 118.2H125C142 118.2 148 119.3 168 119.3H210M30 123.1H125C142 123.1 148 123.7 168 123.7H210" stroke-width="0.8" clip-path="url(#v1-panel)"/>
                    <path d="M30 65H125C142 65 148 60 168 60H210V76H168C148 76 142 69 125 69H30Z" class="fill-primary/20 stroke-primary"/>
                    <path d="M60 128v8h22v-8M158 128v8h22v-8"/>
                    <path d="M30 144h180M30 140v8M210 140v8" stroke-width="0.8"/>
                </svg>
                <h3 class="text-xl font-semibold">Quatt v1</h3>
                <p class="mt-1 flex justify-between text-sm text-neutral-600">{{ __(':count parts mapped', ['count' => 15]) }} <span class="text-primary group-hover:translate-x-1">→</span></p>
            </a>

            <a href="/quatt/v1-5" class="group border-r border-b border-neutral-200 p-6 hover:bg-neutral-50">
                <span class="font-mono text-xs text-neutral-500">v1.5 · {{ __('Outdoor unit') }}</span>
                <svg viewBox="0 0 240 150" class="my-6 w-full text-neutral-400 group-hover:text-primary" fill="none" stroke="currentColor" stroke-width="1.2">
                    <clipPath id="v15-panel">
                        <rect x="30" y="14" width="180" height="114" rx="6"/>
                    </clipPath>
                    <rect x="30" y="14" width="180" height="114" rx="6"/>
                    <path d="M30 59.9H125C142 59.9 148 55.4 168 55.4H210M30 54.8H125C142 54.8 148 50.8 168 50.8H210M30 49.7H125C142 49.7 148 46.2 168 46.2H210M30 44.6H125C142 44.6 148 41.6 168 41.6H210M30 39.5H125C142 39.5 148 37.0 168 37.0H210M30 34.4H125C142 34.4 148 32.4 168 32.4H210M30 29.3H125C142 29.3 148 27.8 168 27.8H210M30 24.2H125C142 24.2 148 23.2 168 23.2H210M30 19.1H125C142 19.1 148 18.6 168 18.6H210M30 73.9H125C142 73.9 148 80.3 168 80.3H210M30 78.8H125C142 78.8 148 84.7 168 84.7H210M30 83.8H125C142 83.8 148 89.0 168 89.0H210M30 88.7H125C142 88.7 148 93.3 168 93.3H210M30 93.6H125C142 93.6 148 97.7 168 97.7H210M30 98.5H125C142 98.5 148 102.0 168 102.0H210M30 103.4H125C142 103.4 148 106.3 168 106.3H210M30 108.3H125C142 108.3 148 110.7 168 110.7H210M30 113.2H125C142 113.2 148 115.0 168 115.0H210M30 118.2H125C142 118.2 148 119.3 168 119.3H210M30 123.1H125C142 123.1 148 123.7 168 123.7H210" stroke-width="0.8" clip-path="url(#v15-panel)"/>
                    <path d="M30 65H125C142 65 148 60 168 60H210V76H168C148 76 142 69 125 69H30Z" class="fill-primary/20 stroke-primary"/>
                    <path d="M60 128v8h22v-8M158 128v8h22v-8"/>
                    <path d="M30 144h180M30 140v8M210 140v8" stroke-width="0.8"/>
                </svg>
                <h3 class="text-xl font-semibold">Quatt v1.5</h3>
                <p class="mt-1 flex justify-between text-sm text-neutral-600">{{ __(':count parts mapped', ['count' => 15]) }} <span class="text-primary group-hover:translate-x-1">→</span></p>
            </a>

            <a href="/quatt/v2" class="group border-r border-b border-neutral-200 p-6 hover:bg-neutral-50">
                <span class="font-mono text-xs text-neutral-500">v2 · {{ __('Outdoor unit') }}</span>
                <svg viewBox="0 0 240 150" class="my-6 w-full text-neutral-400 group-hover:text-primary" fill="none" stroke="currentColor" stroke-width="1.2">
                    <clipPath id="v2-panel">
                        <rect x="22" y="12" width="196" height="118" rx="10"/>
                    </clipPath>
                    <rect x="22" y="12" width="196" height="118" rx="10"/>
                    <path d="M22 16H95C115 16 120 16.0 145 16.0H218M22 20H95C115 20 120 19.7 145 19.7H218M22 24H95C115 24 120 23.3 145 23.3H218M22 28H95C115 28 120 27.0 145 27.0H218M22 32H95C115 32 120 30.7 145 30.7H218M22 36H95C115 36 120 34.3 145 34.3H218M22 40H95C115 40 120 38.0 145 38.0H218M22 44H95C115 44 120 41.7 145 41.7H218M22 48H95C115 48 120 45.3 145 45.3H218M22 52H95C115 52 120 49.0 145 49.0H218M22 56H95C115 56 120 52.7 145 52.7H218M22 60H95C115 60 120 56.3 145 56.3H218M22 64H95C115 64 120 60.0 145 60.0H218M22 68H95C115 68 120 63.7 145 63.7H218M22 72H95C115 72 120 67.3 145 67.3H218M22 76H95C115 76 120 71.0 145 71.0H218M22 80H95C115 80 120 74.7 145 74.7H218M22 84H95C115 84 120 78.3 145 78.3H218M22 88H95C115 88 120 82.0 145 82.0H218M22 92H95C115 92 120 85.7 145 85.7H218M22 96H95C115 96 120 89.3 145 89.3H218M22 100H95C115 100 120 93.0 145 93.0H218M22 104H95C115 104 120 96.7 145 96.7H218M22 108H95C115 108 120 100.3 145 100.3H218M22 112H95C115 112 120 104.0 145 104.0H218" stroke-width="0.8" clip-path="url(#v2-panel)"/>
                    <path d="M22 116H95C115 116 120 108 145 108H218V120A10 10 0 0 1 208 130H32A10 10 0 0 1 22 120Z" class="fill-primary/20 stroke-primary"/>
                    <path d="M55 130v8h22v-8M163 130v8h22v-8"/>
                    <path d="M22 146h196M22 142v8M218 142v8" stroke-width="0.8"/>
                </svg>
                <h3 class="text-xl font-semibold">Quatt v2</h3>
                <p class="mt-1 flex justify-between text-sm text-neutral-600">{{ __(':count parts mapped', ['count' => 16]) }} <span class="text-primary group-hover:translate-x-1">→</span></p>
            </a>
        </div>
    </section>

    <section class="border-y border-neutral-200 bg-neutral-50">
        <div class="mx-auto grid max-w-6xl gap-12 px-6 py-20 md:grid-cols-[1fr_2fr]">
            <div>
                <h2 class="text-xl font-semibold">{{ __('Hybrid, Duo or All-Electric?') }}</h2>
                <p class="mt-3 text-neutral-600">{{ __('The outdoor unit is identical across setups. A Duo has two outdoor units, and All-Electric adds indoor units.') }}</p>
            </div>

            <div>
                <h2 class="text-xl font-semibold">{{ __('Not sure which version you have?') }}</h2>
                <p class="mt-3 text-neutral-600">{{ __('Check the label on the side of the outdoor unit.') }}</p>

                <table class="mt-6 w-full border border-neutral-200 bg-white text-left text-sm">
                    <thead class="font-mono text-xs text-neutral-500">
                        <tr class="border-b border-neutral-200">
                            <th class="p-3 font-normal">{{ __('Version') }}</th>
                            <th class="p-3 font-normal">{{ __('Label reads') }}</th>
                            <th class="p-3 font-normal">{{ __('Refrigerant') }}</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-neutral-200">
                        <tr>
                            <td class="p-3 font-medium">v1</td>
                            <td class="p-3 font-mono text-primary">AMM4</td>
                            <td class="p-3">–</td>
                        </tr>
                        <tr>
                            <td class="p-3 font-medium">v1.5</td>
                            <td class="p-3 font-mono text-primary">AMM4-V1.5</td>
                            <td class="p-3">R32</td>
                        </tr>
                        <tr>
                            <td class="p-3 font-medium">v2</td>
                            <td class="p-3 font-mono text-primary">AMH6, AMH6-2</td>
                            <td class="p-3">R290</td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </section>

    <section class="mx-auto max-w-6xl px-6 py-20">
        <h2 class="text-3xl font-semibold tracking-tight">{{ __('How it works') }}</h2>

        <ol class="mt-10 grid gap-10 md:grid-cols-3">
            <li class="border-t border-dashed border-neutral-300 pt-6">
                <span class="grid size-8 place-items-center rounded-full border border-primary font-mono text-sm text-primary">1</span>
                <h3 class="mt-4 font-semibold">{{ __('Pick your model') }}</h3>
                <p class="mt-1 text-neutral-600">{{ __("Choose your unit, and check the label if you're unsure of the version.") }}</p>
            </li>
            <li class="border-t border-dashed border-neutral-300 pt-6">
                <span class="grid size-8 place-items-center rounded-full border border-primary font-mono text-sm text-primary">2</span>
                <h3 class="mt-4 font-semibold">{{ __('Find the part') }}</h3>
                <p class="mt-1 text-neutral-600">{{ __("Tap a number on the diagram to see what the part does and what's known about it.") }}</p>
            </li>
            <li class="border-t border-dashed border-neutral-300 pt-6">
                <span class="grid size-8 place-items-center rounded-full bg-primary font-mono text-sm text-white">3</span>
                <h3 class="mt-4 font-semibold">{{ __('Share a shop') }}</h3>
                <p class="mt-1 text-neutral-600">{{ __("Suggest a shop link where you found a part. After review, it's visible to everyone.") }}</p>
            </li>
        </ol>
    </section>
@endsection
