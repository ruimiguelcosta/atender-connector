<?php

namespace AtenderConnector\Contracts;

use AtenderConnector\DocumentPage;
use Illuminate\Http\Request;

/**
 * O site implementa esta interface para dizer que conteúdos o Atender pode indexar.
 *
 * A listagem tem de ser completa e estável: o Atender percorre todas as páginas e apaga da base de
 * conhecimento os documentos que deixaram de aparecer. Use um cursor opaco (ex.: o último id visto).
 */
interface ContentProvider
{
    /**
     * Nome do site, para o Atender mostrar na ligação.
     */
    public function name(Request $request): string;

    /**
     * @param  string|null  $cursor  o nextCursor da página anterior; null na primeira
     * @param  int  $limit  documentos por página (já limitado ao máximo configurado)
     */
    public function documents(Request $request, ?string $cursor, int $limit): DocumentPage;
}
