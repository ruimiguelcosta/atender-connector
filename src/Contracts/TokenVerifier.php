<?php

namespace AtenderConnector\Contracts;

use Illuminate\Http\Request;

/**
 * Confirma se o token enviado pelo Atender é válido para este pedido (e, num site multi-tenant, para este domínio).
 */
interface TokenVerifier
{
    public function verify(Request $request, string $token): bool;
}
