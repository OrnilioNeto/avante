<?php

// Ensure PHP temp dir points to a writable location inside the app to avoid
// rename() permission errors when compiling Blade templates inside containers
// where /tmp may be restricted. Uses storage/framework/tmp.
$tempDir = __DIR__ . '/../storage/framework/tmp';
if (!is_dir($tempDir)) {
    @mkdir($tempDir, 0777, true);
}
@putenv('TMPDIR=' . $tempDir);
// Also set PHP's sys_temp_dir to ensure functions like tempnam() use the writable folder
@ini_set('sys_temp_dir', $tempDir);

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use App\Http\Middleware\Authenticate;
use App\Http\Middleware\CheckRole;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        $middleware->alias([
            'auth' => Authenticate::class,
            'role' => CheckRole::class,
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        //
    })->create();
