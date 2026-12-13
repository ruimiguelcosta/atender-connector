<?php

namespace AtenderConnector\Http\Controllers;

use AtenderConnector\Contracts\ContentProvider;
use AtenderConnector\Document;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;

class DocumentsController extends Controller
{
    public const VERSION = 1;

    public function __construct(protected ContentProvider $provider) {}

    /**
     * Confirma a ligação: o Atender usa-o no botão «Testar ligação».
     */
    public function ping(Request $request): JsonResponse
    {
        return response()->json([
            'ok' => true,
            'name' => $this->provider->name($request),
            'version' => self::VERSION,
        ]);
    }

    public function index(Request $request): JsonResponse
    {
        $max = max(1, (int) config('atender-connector.max_limit', 200));
        $limit = min($max, max(1, (int) $request->query('limit', 100)));
        $cursor = $request->filled('cursor') ? (string) $request->query('cursor') : null;

        $page = $this->provider->documents($request, $cursor, $limit);

        return response()->json([
            'data' => array_map(fn (Document $document) => $document->toArray(), $page->documents),
            'next_cursor' => $page->nextCursor,
            'total' => $page->total,
        ]);
    }
}
