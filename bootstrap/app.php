<?php

use App\Http\Middleware\Authenticate;
use App\Http\Middleware\EnsureAccountIsActive;
use App\Http\Middleware\EnsureCoordinationAccount;
use App\Http\Middleware\EnsureRequiredPasswordHasBeenChanged;
use App\Http\Middleware\EnsureSandboxDonationsEnabled;
use App\Http\Middleware\EnsureUserHasRole;
use App\Http\Middleware\PrivateCoordinationResponse;
use App\Http\Middleware\PrivateReportResponse;
use App\Http\Middleware\ValidateFictionalCard;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Auth\AuthenticationException;
use Illuminate\Contracts\Auth\Middleware\AuthenticatesRequests;
use Illuminate\Cookie\Middleware\EncryptCookies;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Exceptions\HttpResponseException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Validation\ValidationException;
use Symfony\Component\HttpKernel\Exception\HttpExceptionInterface;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        $middleware->prepend(PrivateReportResponse::class);
        $middleware->prepend(ValidateFictionalCard::class);
        $middleware->web(prepend: [PrivateCoordinationResponse::class]);
        $middleware->prependToPriorityList(AuthenticatesRequests::class, EnsureCoordinationAccount::class);
        $middleware->prependToPriorityList(EncryptCookies::class, EnsureSandboxDonationsEnabled::class);
        // Preserve canonical outcomes and history filters; Form Requests normalize their allowlisted text.
        $middleware->trimStrings(except: [fn ($request) => PrivateReportResponse::applies($request) || PrivateCoordinationResponse::applies($request) || $request->is('admin/help-applications/in-review/*/duplicate-warnings/*/resolve', 'admin/help-applications/in-review/*/decide', 'admin/help-applications/decided', 'admin/help-applications/decided/*', 'ar/cases', 'en/cases', 'ar/cases/*/donate', 'en/cases/*/donate', 'ar/donations/*', 'en/donations/*')]);
        $middleware->convertEmptyStringsToNull(except: [fn ($request) => PrivateReportResponse::applies($request) || PrivateCoordinationResponse::applies($request)]);
        $middleware->alias([
            'auth' => Authenticate::class,
            'role' => EnsureUserHasRole::class,
        ]);

        $middleware->web(append: [
            EnsureAccountIsActive::class,
            EnsureRequiredPasswordHasBeenChanged::class,
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        $exceptions->respond(function ($response) {
            if (request()->routeIs('donations.checkout', 'donations.card', 'donations.show') && $response->getStatusCode() >= 400) {
                $locale = request()->route('locale') === 'ar' ? 'ar' : 'en';
                $message = __('checkout.unavailable', [], $locale);
                $safe = request()->expectsJson()
                    ? response()->json(['message' => $message], $response->getStatusCode())
                    : response($message, $response->getStatusCode());
                foreach (['Retry-After', 'X-RateLimit-Limit', 'X-RateLimit-Remaining'] as $name) {
                    if ($response->headers->has($name)) {
                        $safe->headers->set($name, $response->headers->get($name));
                    }
                }

                return $safe->withHeaders([
                    'Cache-Control' => 'no-store, private',
                    'Pragma' => 'no-cache',
                    'Referrer-Policy' => 'no-referrer',
                    'X-Content-Type-Options' => 'nosniff',
                ]);
            }
            if (preg_match('~\A[^/]+/cases/[^/]+/impact\z~', request()->path()) === 1) {
                if ($response->getStatusCode() >= 400) {
                    $response = response('Not Found', $response->getStatusCode() < 500 ? 404 : 500);
                }
                $response->headers->set('Cache-Control', 'no-store, private');
                $response->headers->set('Pragma', 'no-cache');
                $response->headers->set('X-Content-Type-Options', 'nosniff');
                $response->headers->set('Referrer-Policy', 'no-referrer');

                return $response;
            }
            if (preg_match('~\A[^/]+/home/(?:categories|campaigns)\z~', request()->path()) === 1 && $response->getStatusCode() >= 400) {
                $status = $response->getStatusCode();
                $safe = response()->json(['message' => 'Homepage content is unavailable.'], $status)
                    ->withHeaders(['Cache-Control' => 'no-store, private', 'Pragma' => 'no-cache', 'X-Content-Type-Options' => 'nosniff']);
                if ($response->headers->has('Retry-After')) {
                    $safe->headers->set('Retry-After', $response->headers->get('Retry-After'));
                }

                return $safe;
            }
            if (preg_match('~\A(?!admin/)[^/]+/categories/[^/]+/image\z~', request()->path()) === 1 && $response->getStatusCode() >= 400) {
                return response('Not Found', 404, [
                    'X-Content-Type-Options' => 'nosniff',
                    'Cache-Control' => 'no-store, private',
                    'Pragma' => 'no-cache',
                ]);
            }
            if (PrivateReportResponse::applies(request())) {
                return PrivateReportResponse::protect($response);
            }
            if (PrivateCoordinationResponse::applies(request())) {
                if (request()->is('admin/aid-delivery/*', 'help-applications/*/aid-delivery/*') && $response->getStatusCode() >= 400) {
                    $response = response('Private sandbox delivery is unavailable. / التسليم التجريبي الخاص غير متاح.', $response->getStatusCode());
                }
                $response->headers->set('X-Robots-Tag', 'noindex, nofollow');
                $response->headers->set('Cache-Control', 'no-store, private');
                $response->headers->set('Pragma', 'no-cache');
                $response->headers->set('Referrer-Policy', 'no-referrer');
                $response->headers->set('X-Content-Type-Options', 'nosniff');
            }

            return $response;
        });
        $exceptions->report(function (Throwable $exception) {
            if (PrivateReportResponse::applies(request())) {
                // Do not log exception arguments, SQL bindings, or authenticated-user context.
                return false;
            }
            if (! (request()->routeIs('donations.*') || PrivateCoordinationResponse::applies(request()))
                || $exception instanceof AuthenticationException
                || $exception instanceof ValidationException
                || $exception instanceof HttpResponseException
                || $exception instanceof HttpExceptionInterface) {
                return null;
            }
            // Do not attach exception request arguments or the default authenticated-user context.
            try {
                Log::warning(PrivateCoordinationResponse::applies(request()) ? 'Private coordination operation failed.' : 'Sandbox donation operation failed.');
            } catch (Throwable) {
            }

            return false;
        });
        $exceptions->render(function (Throwable $exception, Request $request) {
            if (PrivateReportResponse::applies($request)) {
                if ($exception instanceof AuthenticationException || $exception instanceof HttpResponseException) {
                    return null;
                }
                $status = $exception instanceof HttpExceptionInterface ? $exception->getStatusCode()
                    : ($exception instanceof AuthorizationException ? 403 : 500);
                $response = PrivateReportResponse::failure($status);
                if ($exception instanceof HttpExceptionInterface) {
                    foreach ($exception->getHeaders() as $name => $value) {
                        $response->headers->set($name, $value);
                    }
                }

                return PrivateReportResponse::protect($response);
            }
            if (! ($request->routeIs('donations.*') || PrivateCoordinationResponse::applies($request))
                || $exception instanceof AuthenticationException
                || $exception instanceof ValidationException
                || $exception instanceof HttpResponseException
                || ($exception instanceof HttpExceptionInterface && $exception->getStatusCode() < 500)) {
                return null;
            }
            // Private checkout errors must never render debug request/capability details.
            $message = PrivateCoordinationResponse::applies($request) ? 'Private coordination could not be completed. / تعذر إكمال التنسيق الخاص.' : 'Sandbox checkout could not be completed. / تعذر إكمال الدفع التجريبي.';
            $response = $request->expectsJson() ? response()->json(['message' => $message], 500) : response($message, 500);
            $response->headers->set('Cache-Control', 'no-store, private');
            $response->headers->set('Pragma', 'no-cache');
            $response->headers->set('Referrer-Policy', 'no-referrer');
            $response->headers->set('X-Content-Type-Options', 'nosniff');

            return $response;
        });
        $exceptions->dontFlash(['amount', 'note', 'entry_key', 'idempotency_token', 'identity_document_number', 'document', 'purpose', 'consent', 'resolution_note', 'decision_note', 'body', 'delivery_details', 'card_number', 'expiry_month', 'expiry_year', 'cvv', 'cardholder_name']);
    })->create();
