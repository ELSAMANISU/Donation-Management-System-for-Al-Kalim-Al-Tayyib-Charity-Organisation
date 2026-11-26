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
        $number = $input['card_number'] ?? null;
        $normalized = is_string($number) && strlen($number) <= 32 ? str_replace(' ', '', $number) : '';
        $cards = config('donations.test_cards');
        $outcome = $cards[$normalized] ?? null;
        $errors = $outcome === null ? ['card_number'] : [];

        foreach (['expiry_month' => 'test_expiry_month', 'expiry_year' => 'test_expiry_year', 'cvv' => 'test_cvv'] as $field => $fixture) {
            if (($input[$field] ?? null) !== config('donations.'.$fixture)) {
                $errors[] = $field;
            }
        }

        if ($request->query->count() !== 0 || $request->files->count() !== 0
            || array_diff(array_keys($input), ['_token', 'card_number', 'expiry_month', 'expiry_year', 'cvv']) !== []) {
            $errors[] = 'submission';
        }

        // Downstream Laravel code receives the CSRF token and an allowlisted decision only.
        $safeBody = is_string($input['_token'] ?? null) ? ['_token' => $input['_token']] : [];
        $server = $request->server->all();
        $server['QUERY_STRING'] = '';
        $server['REQUEST_URI'] = explode('?', $request->getRequestUri(), 2)[0];
        $request->initialize([], $safeBody, $request->attributes->all(), $request->cookies->all(), [], $server, '');
        $request->setJson(new InputBag($safeBody));
        $request->attributes->set('fictional_card', ['errors' => $errors, 'outcome' => $outcome]);
        unset($input, $number, $normalized);

        return $next($request);
    }
}
