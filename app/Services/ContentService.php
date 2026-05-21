<?php

namespace App\Services;

use App\Data\PageData;
use App\Data\WorkData;

/**
 * Content Service — reads all flat-file content into validated DTOs.
 * Equivalent to the TypeScript data layer (content.ts).
 */
class ContentService
{
    private string $contentPath;
    private string $pagesPath;
    private string $dataPath;

    public function __construct(
        private MarkdownService $markdown,
    ) {
        $this->contentPath = base_path('content');
        $this->pagesPath = base_path('content/pages');
        $this->dataPath = base_path('content/data');
    }

    // ─── Profile ────────────────────────────────────────────

    public function profile(): array
    {
        return require "{$this->dataPath}/profile.php";
    }

    // ─── Pages (Markdown-driven) ────────────────────────────

    public function pages(): array
    {
        $pages = [];
        foreach (glob("{$this->pagesPath}/*.md") as $file) {
            $parsed = $this->markdown->parseFile($file);
            $meta = $parsed['meta'];
            $pages[] = new PageData([
                'title' => $meta['title'] ?? basename($file, '.md'),
                'slug' => $meta['slug'] ?? basename($file, '.md'),
                'content' => $parsed['html'],
                'meta' => $meta,
            ]);
        }
        return $pages;
    }

    public function page(string $slug): ?PageData
    {
        foreach ($this->pages() as $page) {
            if ($page->slug === $slug) return $page;
        }
        return null;
    }

    // ─── Works (Portfolio) ──────────────────────────────────

    public function works(): array
    {
        $raw = require "{$this->dataPath}/works.php";
        return array_map(fn($w) => new WorkData($w), $raw);
    }

    public function sortedWorks(): array
    {
        $works = $this->works();
        usort($works, fn($a, $b) =>
            $b->year !== $a->year
                ? $b->year <=> $a->year
                : ($b->month ?? 0) <=> ($a->month ?? 0)
        );
        return $works;
    }

    public function worksByCategory(string $category): array
    {
        return array_values(array_filter(
            $this->sortedWorks(),
            fn($w) => $w->category === $category
        ));
    }

    public function featuredWorks(): array
    {
        return array_values(array_filter(
            $this->sortedWorks(),
            fn($w) => $w->featured !== null
        ));
    }

    public function work(string $slug): ?WorkData
    {
        foreach ($this->works() as $work) {
            if ($work->slug === $slug) return $work;
        }
        return null;
    }

    public function categories(): array
    {
        $cats = [];
        foreach ($this->works() as $w) {
            $cats[$w->category] = ($cats[$w->category] ?? 0) + 1;
        }
        return $cats;
    }

    // ─── Skills ─────────────────────────────────────────────

    public function skills(): array
    {
        return require "{$this->dataPath}/skills.php";
    }

    public function skillsByCategory(string $category): array
    {
        return array_values(array_filter(
            $this->skills(),
            fn($s) => $s['category'] === $category
        ));
    }

    public function skillCategories(): array
    {
        return ['design', 'technology', 'art'];
    }

    // ─── Tools ──────────────────────────────────────────────

    public function tools(): array
    {
        return require "{$this->dataPath}/tools.php";
    }

    public function toolsByCategory(string $category): array
    {
        return array_values(array_filter(
            $this->tools(),
            fn($t) => $t['category'] === $category
        ));
    }

    // ─── Likes ──────────────────────────────────────────────

    public function likes(): array
    {
        return require "{$this->dataPath}/likes.php";
    }

    // ─── Featured Colors ────────────────────────────────────

    public function featuredColorMap(): array
    {
        return [
            'yellow' => '#eab308',
            'green' => '#22c55e',
            'electric-green' => '#39ff14',
            'orange' => '#f97316',
            'ocean' => '#06b6d4',
            'gold' => '#f59e0b',
            'pink' => '#ec4899',
            'cloud' => '#94a3b8',
            'red' => '#ef4444',
        ];
    }
}
