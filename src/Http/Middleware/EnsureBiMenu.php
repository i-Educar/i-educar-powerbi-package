<?php

namespace iEducar\Packages\Bis\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

/**
 * Mantido por compatibilidade de alias `ieducar.bi.menu`.
 * O menu lateral do BI passou a ser o shell Buriti (MenuFluxo), sem injetar o menu completo do core.
 */
class EnsureBiMenu
{
    public function handle(Request $request, Closure $next)
    {
        return $next($request);
    }
}
