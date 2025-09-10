<?php

namespace App\Exceptions;

use Illuminate\Database\QueryException;
use Illuminate\Foundation\Exceptions\Handler as ExceptionHandler;
use Throwable;
use Illuminate\Validation\ValidationException;

class Handler extends ExceptionHandler
{
    /**
     * The list of the inputs that are never flashed to the session on validation exceptions.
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

         $this->renderable(function (ValidationException $e, $request) {
            return response()->json([
                'message' => 'Validation Error',
                'errors' => $e->errors(),
            ], 422);
        });
         $this->renderable(function (QueryException $e, $request) {
        return response()->json([
            'message' => 'Kesalahan database',
            'error'   => $e->getMessage()
        ], 500);
    });

    // Tangani exception umum → JSON
    $this->renderable(function (Throwable $e, $request) {
        return response()->json([
            'message' => 'Terjadi kesalahan',
            'error'   => $e->getMessage()
        ], 500);
    });

    }
}
