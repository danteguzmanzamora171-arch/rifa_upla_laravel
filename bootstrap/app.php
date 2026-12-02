<?php
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Foundation\Configuration\Exceptions;
return Application::configure(basePath: dirname(__DIR__))->withRouting(web: __DIR__.'/../routes/web.php', api: __DIR__.'/../routes/api.php')->withMiddleware(function(Middleware $middleware){$middleware->alias(['jwt'=>\App\Http\Middleware\Jwt::class]);})->withExceptions(function(Exceptions $exceptions){$exceptions->shouldRenderJsonWhen(fn($request,$e)=>$request->is('api/*') || $request->expectsJson());})->create();
