<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__ . '/../routes/web.php',
        commands: __DIR__ . '/../routes/console.php',
        health: '/up',
    )

    ->withMiddleware(function (Middleware $middleware): void {

        // Middleware del sistema anterior.
        // Lo conservamos para evitar afectar rutas existentes.
        $middleware->alias([
            'institution.active' =>
                \App\Http\Middleware\EnsureActiveInstitution::class,
        ]);

        // Redirección cuando no existe una sesión autenticada.
        $middleware->redirectGuestsTo(function ($request) {

            // Nuevo portal institucional:
            // administradores, docentes, alumnos y familiares.
            if (
                $request->is('institucional')
                || $request->is('institucional/*')
                || $request->is('teacher')
                || $request->is('teacher/*')
                || $request->is('student')
                || $request->is('guardian')
            ) {
                return route('institution.login');
            }

            // Consola central de Nantli Soluciones.
            if (
                $request->is('nantli')
                || $request->is('nantli/*')
            ) {
                return route('nantli.login');
            }

            // Aplicación anterior, mientras terminamos la migración.
            return route('login');
        });
    })

    ->withExceptions(function (Exceptions $exceptions): void {
        //
    })->create();
