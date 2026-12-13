<?php

namespace AtenderConnector\Tests;

use AtenderConnector\AtenderConnectorServiceProvider;
use AtenderConnector\Contracts\ContentProvider;
use AtenderConnector\Contracts\TokenVerifier;
use AtenderConnector\Document;
use AtenderConnector\DocumentPage;
use DateTimeImmutable;
use Illuminate\Http\Request;
use Orchestra\Testbench\TestCase;

class DocumentsEndpointTest extends TestCase
{
    protected function getPackageProviders($app): array
    {
        return [AtenderConnectorServiceProvider::class];
    }

    protected function defineEnvironment($app): void
    {
        $app['config']->set('atender-connector.token_hash', hash('sha256', 'segredo-do-site'));
        $app['config']->set('atender-connector.max_limit', 2);

        $app->bind(ContentProvider::class, fn () => new class implements ContentProvider
        {
            public function name(Request $request): string
            {
                return 'Site de teste';
            }

            public function documents(Request $request, ?string $cursor, int $limit): DocumentPage
            {
                $all = [
                    new Document('page:1:pt', 'https://site.test/sobre', 'Sobre nós', 'Somos uma quinta no Douro.', 'pt', 'page', new DateTimeImmutable('2026-12-01T10:00:00+00:00')),
                    new Document('page:2:pt', 'https://site.test/provas', 'Provas de vinho', 'Provas todos os dias às 15h.', 'pt', 'page'),
                    new Document('page:3:pt', 'https://site.test/contactos', 'Contactos', 'Telefone 254 000 000.', 'pt', 'page'),
                ];
                $offset = (int) $cursor;
                $slice = array_slice($all, $offset, $limit);
                $next = $offset + $limit < count($all) ? (string) ($offset + $limit) : null;

                return new DocumentPage($slice, $next, count($all));
            }
        });
    }

    /**
     * @return array<string, string>
     */
    protected function auth(string $token = 'segredo-do-site'): array
    {
        return ['Authorization' => "Bearer {$token}"];
    }

    public function test_requests_without_a_valid_token_are_refused(): void
    {
        $this->getJson('/atender-connector/v1/documents')->assertUnauthorized();
        $this->getJson('/atender-connector/v1/documents', $this->auth('errado'))->assertUnauthorized();
        $this->getJson('/atender-connector/v1/ping', $this->auth('errado'))->assertUnauthorized();
    }

    public function test_ping_confirms_the_connection_and_names_the_site(): void
    {
        $this->getJson('/atender-connector/v1/ping', $this->auth())
            ->assertOk()
            ->assertJson(['ok' => true, 'name' => 'Site de teste', 'version' => 1]);
    }

    public function test_documents_are_listed_page_by_page_up_to_the_configured_limit(): void
    {
        $first = $this->getJson('/atender-connector/v1/documents?limit=50', $this->auth())->assertOk();
        $first->assertJsonCount(2, 'data')
            ->assertJsonPath('data.0.id', 'page:1:pt')
            ->assertJsonPath('data.0.updated_at', '2026-12-01T10:00:00+00:00')
            ->assertJsonPath('next_cursor', '2')
            ->assertJsonPath('total', 3);

        $this->getJson('/atender-connector/v1/documents?cursor=2', $this->auth())->assertOk()
            ->assertJsonCount(1, 'data')
            ->assertJsonPath('data.0.title', 'Contactos')
            ->assertJsonPath('next_cursor', null);
    }

    public function test_a_site_can_verify_tokens_its_own_way(): void
    {
        $this->app->bind(TokenVerifier::class, fn () => new class implements TokenVerifier
        {
            public function verify(Request $request, string $token): bool
            {
                return $token === 'token-do-dominio';
            }
        });

        $this->getJson('/atender-connector/v1/ping', $this->auth('token-do-dominio'))->assertOk();
        $this->getJson('/atender-connector/v1/ping', $this->auth())->assertUnauthorized();
    }
}
