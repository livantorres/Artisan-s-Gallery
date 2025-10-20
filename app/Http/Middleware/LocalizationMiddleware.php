<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class LocalizationMiddleware
{
    /**
     * Manejar una solicitud entrante
     */
    public function handle(Request $request, Closure $next): Response
    {
        // Prioridad: 1. Usuario autenticado, 2. Sesión, 3. Header Accept-Language, 4. Configuración app
        $locale = $this->getLocale($request);
        
        // Establecer locale
        App::setLocale($locale);
        
        // Guardar en sesión para requests futuros
        if (!$request->session()->has('locale')) {
            $request->session()->put('locale', $locale);
        }

        return $next($request);
    }

    /**
     * Determinar el locale a usar
     */
    private function getLocale(Request $request): string
    {
        // 1. Verificar si el usuario está autenticado y tiene preferencia
        if (Auth::check() && Auth::user()->locale) {
            return Auth::user()->locale;
        }

        // 2. Verificar si hay un locale en la sesión
        if ($request->session()->has('locale')) {
            return $request->session()->get('locale');
        }

        // 3. Verificar header Accept-Language del navegador
        $browserLocale = $request->getPreferredLanguage(['es', 'en', 'fr']);
        if ($browserLocale) {
            return $browserLocale;
        }

        // 4. Usar locale por defecto de la aplicación
        return config('app.locale', 'es');
    }
}