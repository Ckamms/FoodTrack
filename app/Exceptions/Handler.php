<?php

namespace App\Exceptions;

use Illuminate\Foundation\Exceptions\Handler as ExceptionHandler;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;
use Symfony\Component\HttpKernel\Exception\AccessDeniedHttpException;
use Illuminate\Database\QueryException;
use Illuminate\Auth\AuthenticationException;
use Illuminate\Validation\ValidationException;
use Illuminate\Support\Facades\Log;
use Throwable;

class Handler extends ExceptionHandler
{
    /**
     * A list of exception types with their corresponding custom log levels.
     *
     * @var array<class-string<\Throwable>, \Psr\Log\LogLevel::*>
     */
    protected $levels = [
        //
    ];

    /**
     * A list of the exception types that are not reported.
     *
     * @var array<int, class-string<\Throwable>>
     */
    protected $dontReport = [
        //
    ];

    /**
     * A list of the inputs that are never flashed to the session on validation exceptions.
     *
     * @var array<int, string>
     */
    protected $dontFlash = [
        'current_password',
        'password',
        'password_confirmation',
    ];

    /**
     * Register the exception handling callbacks for the application.
     */
    public function register(): void
    {
        $this->reportable(function (Throwable $e) {
            //
        });
    }

    /**
     * Render an exception into an HTTP response.
     */
    public function render($request, Throwable $e)
    {
        // Handle 404 - Model Not Found
        if ($e instanceof ModelNotFoundException) {
            Log::warning('Resource not found', [
                'model' => $e->getModel(),
                'url' => $request->fullUrl(),
                'user_id' => auth()->id(),
                'ip_address' => $request->ip(),
            ]);

            if ($request->expectsJson()) {
                return response()->json([
                    'error' => 'Resource not found',
                    'message' => 'The requested resource does not exist.'
                ], 404);
            }

            return response()->view('errors.404', [
                'message' => 'The resource you are looking for could not be found.',
            ], 404);
        }

        // Handle 404 - Page Not Found
        if ($e instanceof NotFoundHttpException) {
            Log::warning('Page not found', [
                'url' => $request->fullUrl(),
                'user_id' => auth()->id(),
                'ip_address' => $request->ip(),
            ]);

            if ($request->expectsJson()) {
                return response()->json([
                    'error' => 'Page not found',
                    'message' => 'The requested page does not exist.'
                ], 404);
            }

            return response()->view('errors.404', [
                'message' => 'The page you are looking for could not be found.',
            ], 404);
        }

        // Handle 403 - Access Denied
        if ($e instanceof AccessDeniedHttpException) {
            Log::warning('Access denied', [
                'url' => $request->fullUrl(),
                'user_id' => auth()->id(),
                'user_role' => auth()->user()->role ?? 'guest',
                'ip_address' => $request->ip(),
            ]);

            if ($request->expectsJson()) {
                return response()->json([
                    'error' => 'Access denied',
                    'message' => 'You do not have permission to access this resource.'
                ], 403);
            }

            return response()->view('errors.403', [], 403);
        }

        // Handle Database Connection Errors
        if ($e instanceof QueryException) {
            Log::error('Database error', [
                'message' => $e->getMessage(),
                'sql' => $e->getSql() ?? 'N/A',
                'url' => $request->fullUrl(),
                'user_id' => auth()->id(),
            ]);

            if ($request->expectsJson()) {
                return response()->json([
                    'error' => 'Database error',
                    'message' => 'A database error occurred. Please try again later.'
                ], 500);
            }

            return response()->view('errors.500', [
                'message' => 'A database error occurred. Please try again later.',
            ], 500);
        }

        // Handle Authentication Errors
        if ($e instanceof AuthenticationException) {
            Log::info('Unauthenticated access attempt', [
                'url' => $request->fullUrl(),
                'ip_address' => $request->ip(),
            ]);

            if ($request->expectsJson()) {
                return response()->json([
                    'error' => 'Unauthenticated',
                    'message' => 'Please login to continue.'
                ], 401);
            }

            return redirect()->route('login')
                ->with('error', 'Please login to continue.');
        }

        // Handle Validation Errors (already handled by Laravel, but log them)
        if ($e instanceof ValidationException) {
            Log::info('Validation failed', [
                'errors' => $e->errors(),
                'url' => $request->fullUrl(),
                'user_id' => auth()->id(),
            ]);
        }

        // Default error handling
        return parent::render($request, $e);
    }
}