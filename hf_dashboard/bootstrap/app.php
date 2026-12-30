<?php

require_once __DIR__ . '/helpers.php';


use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__ . '/../routes/web.php',
        api: __DIR__ . '/../routes/api.php',
        commands: __DIR__ . '/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware) {
        $middleware->validateCsrfTokens(except: [
            'webhooks/razorpay',
        ]);

        $middleware->web(append: [
            \App\Http\Middleware\ContextMiddleware::class,
            \App\Http\Middleware\EnsureAccountActive::class,
        ]);

        $middleware->alias([
            'hierarchy.access' => \App\Http\Middleware\CheckHierarchyAccess::class,
            'account.active' => \App\Http\Middleware\EnsureAccountActive::class,
        ]);
    })
    ->withSchedule(function ($schedule) {
        $schedule->command('hf:cleanup-bin')->daily();
        $schedule->command('hf:cleanup-coupons')->daily();
        // Process queued jobs (mails etc.) every minute when the scheduler cron runs.
        // Skipped while the queue connection is "sync" (direct sending).
        if (config('queue.default') === 'database') {
            $schedule->command('queue:work', ['--stop-when-empty' => true, '--tries' => 3, '--timeout' => 90])->everyMinute();
        }
        // Daily payment/approval pending reminders at 10:00.
        $schedule->command('hf:mail-reminders')->dailyAt('10:00');
    })
    ->withExceptions(function (Exceptions $exceptions) {
        //
    })->create();
