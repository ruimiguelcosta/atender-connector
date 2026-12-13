<?php

return [
    /*
     * Prefixo das rotas: /{prefix}/v1/ping e /{prefix}/v1/documents.
     */
    'prefix' => env('ATENDER_CONNECTOR_PREFIX', 'atender-connector'),

    /*
     * Middleware das rotas. Num site com vários domínios (multi-tenant), junte aqui o middleware
     * que resolve o site pelo domínio, para o fornecedor de conteúdo saber de que site se trata.
     */
    'middleware' => ['api'],

    /*
     * Hash SHA-256 do token que o Atender envia (nunca o token em claro). Usado pelo verificador
     * por omissão; um site com vários domínios pode registar o seu próprio TokenVerifier.
     * Gerar: php -r 'echo hash("sha256", "o-token");'
     */
    'token_hash' => env('ATENDER_CONNECTOR_TOKEN_HASH'),

    /*
     * Máximo de documentos por página.
     */
    'max_limit' => 200,

    /*
     * Pedidos por minuto aceites por endereço IP.
     */
    'rate_limit' => 60,
];
