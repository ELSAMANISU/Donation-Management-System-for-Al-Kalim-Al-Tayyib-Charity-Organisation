<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\InputBag;
use Symfony\Component\HttpFoundation\Response;

final class ValidateFictionalCard
{
    public function handle(Request $request, Closure $next): Response
    {
        if ($request->getRealMethod() !== 'POST' || ! $request->is('en/donations/*/card', 'ar/donations/*/card', 'en/donations/*/card/*', 'ar/donations/*/card/*')) {
            return $next($request);
        }

        $input = $request->isJson() ? $request->json()->all() : $request->request->all();
        $outcome = $input['simulation'] ?? null;
        $errors = [];
        if (! in_array($outcome, ['success', 'failure'], true)
            || $request->query->count() !== 0 || $request->files->count() !== 0
            || array_diff(array_keys($input), ['_token', 'simulation']) !== []) {
            $errors[] = 'submission';
            $outcome = null;
        }

        // Downstream Laravel code receives the CSRF token and an allowlisted decision only.
        $safeBody = is_string($input['_token'] ?? null) ? ['_token' => $input['_token']] : [];
        $server = $request->server->all();
        $server['QUERY_STRING'] = '';
        $server['REQUEST_URI'] = explode('?', $request->getRequestUri(), 2)[0];
        $request->initialize([], $safeBody, $request->attributes->all(), $request->cookies->all(), [], $server, '');
        $request->setJson(new InputBag($safeBody));
        $request->attributes->set('fictional_card', ['errors' => $errors, 'outcome' => $outcome]);
        unset($input);

        return $next($request);
    }
}
