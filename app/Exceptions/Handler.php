<?php

namespace App\Exceptions;

use Illuminate\Foundation\Exceptions\Handler as ExceptionHandler;
use Illuminate\Http\Request;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpKernel\Exception\HttpException;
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

        // Token form basi (419): kembalikan ke halaman asal, bukan "Page Expired".
        $this->renderable(function (HttpException $e, Request $request) {
            if ($e->getStatusCode() !== 419 || $request->expectsJson()) {
                return null;
            }

            if ($request->routeIs('*.login.process')) {
                return redirect()->to($request->url())
                    ->withInput($request->only('email'))
                    ->with('error', 'Halaman login sudah kedaluwarsa. Silakan masuk lagi.');
            }

            if (! Auth::check()) {
                return redirect()->route('home')
                    ->with('error', 'Sesi Anda sudah berakhir. Silakan login kembali.');
            }

            return back()
                ->withInput(Arr::except($request->input(), ['_token', '_method', ...$this->dontFlash]))
                ->with('error', 'Halaman sudah kedaluwarsa dan data belum tersimpan. Silakan kirim sekali lagi.');
        });
    }
}
