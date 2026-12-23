<?php

namespace App\Http\Middleware;

use App\Services\JsonTranslation;
use Closure;
use Illuminate\Http\Request;

class TranslateResponse
{
    public function handle(Request $request, Closure $next)
    {
        $response = $next($request);

        if (app()->getLocale() === 'en' || !method_exists($response, 'getContent')) {
            return $response;
        }

        if ($response->headers->has('Content-Disposition')) {
            return $response;
        }

        $type = (string) $response->headers->get('Content-Type', '');
        if ($type !== '' && !str_contains($type, 'text/html') && !str_contains($type, 'application/xhtml')) {
            return $response;
        }

        $content = $response->getContent();
        if (!is_string($content) || $content === '') {
            return $response;
        }

        $trimmed = ltrim($content);
        if ($trimmed === '' || $trimmed[0] === '{' || $trimmed[0] === '[') {
            return $response;
        }

        if (!str_contains($content, '<')) {
            return $response;
        }

        $response->setContent(JsonTranslation::translateHtml($content));

        return $response;
    }
}
