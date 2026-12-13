<?php

namespace AtenderConnector;

use DateTimeInterface;

/**
 * Um conteúdo do site (página, artigo, ficha) tal como o Atender o indexa.
 */
final readonly class Document
{
    /**
     * @param  string  $id  identificador estável no site, único por língua (ex.: "accommodation:42:pt")
     * @param  string  $content  texto simples, sem HTML; pode ter títulos de secção começados por "## "
     */
    public function __construct(
        public string $id,
        public string $url,
        public string $title,
        public string $content,
        public ?string $language = null,
        public ?string $type = null,
        public ?DateTimeInterface $updatedAt = null,
    ) {}

    /**
     * @return array{id: string, url: string, title: string, language: ?string, type: ?string, updated_at: ?string, content: string}
     */
    public function toArray(): array
    {
        return [
            'id' => $this->id,
            'url' => $this->url,
            'title' => $this->title,
            'language' => $this->language,
            'type' => $this->type,
            'updated_at' => $this->updatedAt?->format(DATE_ATOM),
            'content' => $this->content,
        ];
    }
}
