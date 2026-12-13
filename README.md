# Atender Connector

Liga um site Laravel ao Atender. O Atender lê o conteúdo do site por uma rota autenticada e indexa-o na base de conhecimento de um agente; o botão «Sincronizar» no Atender volta a ler o site e só reindexa o que mudou.

## Instalação

```bash
composer config repositories.atender-connector vcs git@github.com:ruimiguelcosta/atender-connector.git
composer require ruimiguelcosta/atender-connector
```

No `.env`, o hash SHA-256 do token que o Atender mostra ao criar a ligação:

```
ATENDER_CONNECTOR_TOKEN_HASH=...   # php -r 'echo hash("sha256", "o-token");'
```

## Conteúdo do site

Registe uma implementação de `AtenderConnector\Contracts\ContentProvider` num service provider da aplicação:

```php
$this->app->bind(ContentProvider::class, MeuConteudo::class);
```

`documents()` devolve um `DocumentPage` com `Document`s (id estável por língua, URL, título, texto simples, língua, tipo, data de atualização) e o cursor da página seguinte. A listagem tem de ser completa: o Atender apaga os documentos que deixam de aparecer.

Num site com vários domínios, junte o middleware que resolve o domínio em `atender-connector.middleware` e registe um `AtenderConnector\Contracts\TokenVerifier` com um token por domínio.

## Rotas

Todas pedem `Authorization: Bearer <token>`.

- `GET /atender-connector/v1/ping` → `{ok, name, version}`
- `GET /atender-connector/v1/documents?cursor=&limit=` → `{data: [...], next_cursor, total}`
