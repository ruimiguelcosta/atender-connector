<?php

namespace AtenderConnector\Http\Middleware;

use AtenderConnector\Contracts\TokenVerifier;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Só deixa passar pedidos com "Authorization: Bearer <token>" válido.
 */
class AuthenticateAtender
{
    public function __construct(protected TokenVerifier $verifier) {}

    public function handle(Request $request, Closure $next): Response
    {
        $token = (string) $request->bearerToken();

        if ($token === '' || ! $this->verifier->verify($request, $token)) {
            return response()->json(['error' => 'unauthorized'], 401);
        }

        return $next($request);
    }
}
