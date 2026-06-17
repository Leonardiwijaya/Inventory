<?php

namespace App\Exceptions;

use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Database\QueryException;
use Illuminate\Foundation\Exceptions\Handler as ExceptionHandler;
use Illuminate\Validation\ValidationException;
use League\OAuth2\Server\Exception\OAuthServerException;
use Symfony\Component\HttpFoundation\Response;
use Throwable;

class Handler extends ExceptionHandler
{
    const POSTGRES_SQL_FOREIGN_KEY_VIOLATION_ERROR_CODE = '23503';
    /**
     * A list of the exception types that are not reported.
     *
     * @var array
     */
    protected $dontReport = [
        //
    ];

    /**
     * A list of the inputs that are never flashed for validation exceptions.
     *
     * @var array
     */
    protected $dontFlash = [
        'password',
        'password_confirmation',
    ];

    /**
     * Register the exception handling callbacks for the application.
     *
     * @return void
     */
    public function register()
    {
        $this->reportable(function (Throwable $e) {
            //
        });
    }

    /**
     * Report or log an exception.
     *
     * @param  \Throwable  $e
     * @return void
     *
     * @throws \Exception
     */
    public function report(Throwable $e)
    {
        if ($e instanceof OAuthServerException && $e->getCode() === 9) {
            return;
        }
        if ($this->shouldReport($e) && app()->bound('sentry')) {
            app('sentry')->captureException($e);
        }

        parent::report($e);
    }

    /**
     * Render an exception into an HTTP response.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Throwable  $e
     * @return \Symfony\Component\HttpFoundation\Response
     *
     * @throws \Throwable
     */
    public function render($request, Throwable $e)
    {
        if ($request->wantsJson()) {
            if ($e instanceof ValidationException) {
                return $this->validationErrorTransformer($e);
            }

            if ($e instanceof ModelNotFoundException) {
                $name = 'Data';

                return response()->json([
                    'message'       => __('error.not_found_exception', [
                        'name'      => $name
                    ]),
                    'type'          => 'not_found',
                ], Response::HTTP_BAD_REQUEST);
            }

            if (($e instanceof QueryException) && $e->getCode() === self::POSTGRES_SQL_FOREIGN_KEY_VIOLATION_ERROR_CODE) {
                return response()->json([
                    'message' => __('error.update_delete_failed')
                ], Response::HTTP_BAD_REQUEST);
            }

            return response()->json([
                'message' => $e->getMessage()
            ], Response::HTTP_BAD_REQUEST);
        }

        return parent::render($request, $e);
    }

    private function validationErrorTransformer(ValidationException $exception): Response
    {
        $exceptionErrors = $exception->validator->errors()->toArray();
        $errors = [];
        collect($exceptionErrors)
            ->map(function ($item, $key) use (&$errors) {
                data_set($errors, $key, $item[0]);
            });

        return response()->json([
            'message'     => $exception->getMessage(),
            'errors'      => $errors,
        ], Response::HTTP_UNPROCESSABLE_ENTITY);
    }
}
