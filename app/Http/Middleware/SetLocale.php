<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\App;

class SetLocale
{
    /**
     * Handle an incoming request.
     *
     * @param Request $request
     * @param  \Closure  $next
     * @return mixed
     */
    public function handle(Request $request, Closure $next)
    {
        $locale = $request->header('language');
        if (!$locale) {
            $locale = substr($request->header('Accept-Language', ''), 0, 2);
        }

        $supportedLocales = [];
        foreach (config("vksystem.language.language") ?? [] as $item){
            $supportedLocales[] = $item["key"];
        }
        if (!in_array($locale, $supportedLocales)) {
            $locale = 'en';
        }
        if (request()->is('admin/*')) {
            $locale = 'zh-Hans';
        }
        App::setLocale($locale);
        $request->merge(['language' => $locale]);

        return $next($request);
    }
}
