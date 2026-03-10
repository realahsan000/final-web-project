<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        $middleware->alias([
            'admin'           => \App\Http\Middleware\AdminMiddleware::class,
            'receptionist'    => \App\Http\Middleware\ReceptionMiddleware::class,
            'technician'      => \App\Http\Middleware\TechnicianMiddleware::class,
            'staff'           => \App\Http\Middleware\StaffMiddleware::class,
            'password.change' => \App\Http\Middleware\ForcePasswordChangeMiddleware::class,
            'patient.auth'    => \App\Http\Middleware\PatientAuthMiddleware::class,
            'patient.guest'   => \App\Http\Middleware\PatientGuestMiddleware::class,
        ]);

        // Force password change check on every authenticated web request
        $middleware->appendToGroup('web', [
            \App\Http\Middleware\ForcePasswordChangeMiddleware::class,
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        //
    })->create();
