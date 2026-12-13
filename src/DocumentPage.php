<?php

namespace AtenderConnector;

/**
 * Uma página de documentos e o cursor para pedir a seguinte (null = não há mais).
 */
final readonly class DocumentPage
{
    /**
     * @param  list<Document>  $documents
     */
    public function __construct(
        public array $documents,
        public ?string $nextCursor = null,
        public ?int $total = null,
    ) {}
}
