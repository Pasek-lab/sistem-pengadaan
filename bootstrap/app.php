<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;

// ==> 1. IMPORT CLASS-CLASS YANG DIBUTUHKAN DI SINI <==
use Spatie\Permission\Middleware\RoleMiddleware;
use Spatie\Permission\Middleware\PermissionMiddleware;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware) {
        $middleware->alias([
            // ==> 2. PANGGIL NAMA KELASNYA SAJA (TANPA NAMESPACE LENGKAP) <==
            'role'       => RoleMiddleware::class,
            'permission' => PermissionMiddleware::class,
            
            // Ini alias kustom yang kita buat (sudah benar)
            'set.active_role_unit' => \App\Http\Middleware\SetActiveRoleUnit::class,
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions) {
        //
    })->create();