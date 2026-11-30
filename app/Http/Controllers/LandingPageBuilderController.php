<?php

namespace App\Http\Controllers;

use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Contracts\Cache\Repository;
use Illuminate\Support\Facades\Cache;

/**
 * Dummy landing-page-builder API. No real database: pages live in the cache,
 * so edits made through save() persist until the file cache is cleared.
 */
class LandingPageBuilderController extends Controller
{
    /** Ids that exist by default in the dummy data. */
    private const DEFAULT_IDS = [1, 2, 3, 4, 5];

    /** GET /landing-page-builder/get_landingpage_list - all pages, without the heavy page_content. */
    public function index(): JsonResponse
    {
        $ids = array_values(array_unique(array_merge(self::DEFAULT_IDS, $this->cache()->get($this->indexKey(), []))));

        $pages = array_map(function ($id) {
            $page = $this->load((string) $id);
            unset($page['page_content']);

            return $page;
        }, $ids);

        return response()->json(['data' => $pages]);
    }

    /** GET /landing-page-builder/get_landingpage_data/{id} */
    public function show(string $id): JsonResponse
    {
        // The builder reads `response.data[0]`.
        return response()->json(['data' => [$this->load($id)]]);
    }

    /** POST|PUT /landing-page-builder/save/{id} - modify the dummy page. */
    public function save(Request $request, string $id): JsonResponse
    {
        $page = $this->load($id);

        foreach (['title', 'description', 'page_thumbnail', 'page_content', 'is_free', 'is_boxed', 'scroll_to_top', 'is_allow'] as $field) {
            if ($request->has($field)) {
                $value = $request->input($field);
                // page_content is a JSON string in the API contract.
                $page[$field] = ($field === 'page_content' && is_array($value)) ? json_encode($value) : $value;
            }
        }
        $page['modified'] = 1;

        $this->cache()->forever($this->key($id), $page);
        $this->cache()->forever($this->indexKey(), array_values(array_unique(array_merge($this->cache()->get($this->indexKey(), []), [$page['id']]))));

        return response()->json(['data' => [$page]]);
    }

    /** DELETE /landing-page-builder/get_landingpage_data/{id} - reset to the default dummy page. */
    public function reset(string $id): JsonResponse
    {
        $this->cache()->forget($this->key($id));

        return response()->json(['data' => [$this->load($id)]]);
    }

    /** File store on purpose: the dummy data must not depend on the app's DB-backed default cache. */
    private function cache(): Repository
    {
        return Cache::store('file');
    }

    private function indexKey(): string
    {
        return 'landing_page_builder.index';
    }

    private function key(string $id): string
    {
        return "landing_page_builder.page.{$id}";
    }

    private function load(string $id): array
    {
        return $this->cache()->get($this->key($id)) ?? $this->dummy($id);
    }

    private function dummy(string $id): array
    {
        $tree = [
            'id' => 'root',
            'type' => 'container',
            'contentType' => 'root',
            'layout' => 'row',
            'style' => ['width' => '75em'],
            'children' => [[
                'id' => '0',
                'type' => 'container',
                'contentType' => 'section',
                'layout' => 'column',
                'style' => ['display' => 'grid', 'minHeight' => '28em', 'gridTemplateColumns' => 'repeat(auto-fit, minmax(0, 1fr))'],
                'children' => [[
                    'id' => '0.0',
                    'type' => 'container',
                    'contentType' => 'block',
                    'layout' => 'row',
                    'style' => ['boxSizing' => 'border-box', 'padding' => '5.6em', 'display' => 'grid', 'gridTemplateColumns' => '1fr', 'alignItems' => 'center', 'gap' => '1.4em'],
                    'children' => [[
                        'id' => '0.0.0',
                        'type' => 'content',
                        'children' => json_encode([
                            'type' => 'doc',
                            'content' => [[
                                'type' => 'heading',
                                'attrs' => ['textAlign' => null, 'level' => 1],
                                'content' => [['type' => 'text', 'text' => 'Dummy landing page']],
                            ]],
                        ]),
                    ]],
                ]],
            ]],
        ];

        return [
            'id' => is_numeric($id) ? (int) $id : $id,
            'title' => "Dummy Landing Page {$id}",
            'description' => 'Placeholder data for development.',
            'page_thumbnail' => null,
            'page_content' => json_encode($tree),
            'is_free' => 1,
            'is_boxed' => 0,
            'user_id' => 1,
            'created' => now()->toIso8601String(),
            'modified' => 0,
            'is_allow' => 1,
        ];
    }
}
