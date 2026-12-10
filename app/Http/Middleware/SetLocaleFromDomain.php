<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\View;
use Symfony\Component\HttpFoundation\Response;

class SetLocaleFromDomain
{
    public function handle(Request $request, Closure $next): Response
    {
        $host = $request->getHost();

        $locale = str_ends_with($host, '.nl') ? 'nl' : 'en';

        if (App::isLocal() && in_array($request->query('lang'), ['en', 'nl'], true)) {
            $locale = $request->query('lang');
        }

        App::setLocale($locale);

        View::share('localeUrls', $this->localeUrls($request, $host));

        return $next($request);
    }

    /**
     * The URL of the current page in each locale: the .com and .nl domains in
     * production, and a ?lang= link on any other host, such as openheatparts.test.
     */
    private function localeUrls(Request $request, string $host): array
    {
        if (preg_match('/^(.+)\.(nl|com)$/', $host, $matches)) {
            $path = $request->path() === '/' ? '/' : '/'.$request->path();

            return [
                'en' => 'https://'.$matches[1].'.com'.$path,
                'nl' => 'https://'.$matches[1].'.nl'.$path,
            ];
        }

        return [
            'en' => $request->url().'?lang=en',
            'nl' => $request->url().'?lang=nl',
        ];
    }
}
