<?php

namespace AtenderConnector;

use AtenderConnector\Contracts\TokenVerifier;
use Illuminate\Http\Request;

/**
 * Verificador por omissão: compara o hash SHA-256 do token com o de config('atender-connector.token_hash').
 */
class ConfigTokenVerifier implements TokenVerifier
{
    public function verify(Request $request, string $token): bool
    {
        return self::matches($token, config('atender-connector.token_hash'));
    }

    /**
     * Compara um token com um hash SHA-256 guardado, em tempo constante.
     */
    public static function matches(string $token, mixed $expectedHash): bool
    {
        if (! is_string($expectedHash) || strlen($expectedHash) !== 64 || $token === '') {
            return false;
        }

        return hash_equals(strtolower($expectedHash), hash('sha256', $token));
    }
}
