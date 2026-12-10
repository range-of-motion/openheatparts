<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">

        <title>OpenHeatParts</title>

        <link rel="canonical" href="{{ $localeUrls[app()->getLocale()] }}">
        @foreach ($localeUrls as $locale => $url)
            <link rel="alternate" hreflang="{{ $locale }}" href="{{ $url }}">
        @endforeach
        <link rel="alternate" hreflang="x-default" href="{{ $localeUrls['en'] }}">

        @fonts

        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="bg-white font-sans text-neutral-950 antialiased">
        <header class="sticky top-0 z-10 border-b border-neutral-200 bg-white/90 backdrop-blur">
            <nav class="mx-auto flex h-14 max-w-6xl items-center gap-6 px-6 text-sm">
                <a href="/" class="mr-auto flex items-center gap-2 font-semibold tracking-tight">
                    <svg viewBox="0 0 20 20" class="size-5 text-primary" fill="none" stroke="currentColor" stroke-width="1.5">
                        <circle cx="10" cy="10" r="7"/>
                        <path d="M10 0v6M10 14v6M0 10h6M14 10h6"/>
                    </svg>
                    OpenHeatParts
                </a>
                <a href="#models" class="text-neutral-600 hover:text-primary">{{ __('Models') }}</a>
                @if (app()->getLocale() === 'nl')
                    <a href="{{ $localeUrls['en'] }}" hreflang="en" lang="en" class="rounded border border-neutral-200 px-2 py-1 font-mono text-xs text-neutral-600 hover:border-neutral-400">EN</a>
                @else
                    <a href="{{ $localeUrls['nl'] }}" hreflang="nl" lang="nl" class="rounded border border-neutral-200 px-2 py-1 font-mono text-xs text-neutral-600 hover:border-neutral-400">NL</a>
                @endif
            </nav>
        </header>

        @yield('content')

        <footer class="border-t border-neutral-200">
            <p class="mx-auto flex max-w-6xl flex-wrap justify-between gap-4 px-6 py-8 text-sm text-neutral-500">
                <span>{{ __('OpenHeatParts is a community project and is not affiliated with any heat pump manufacturer.') }}</span>
                <span class="font-mono text-xs">openheatparts.com · openheatparts.nl</span>
            </p>
        </footer>
    </body>
</html>
