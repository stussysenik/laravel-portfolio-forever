<?php

namespace App\Services;

use League\CommonMark\GithubFlavoredMarkdownConverter;

class MarkdownService
{
    private GithubFlavoredMarkdownConverter $converter;

    public function __construct()
    {
        $this->converter = new GithubFlavoredMarkdownConverter([
            'html_input' => 'strip',
            'allow_unsafe_links' => false,
        ]);
    }

    /** Parse front matter + markdown body from a .md file */
    public function parseFile(string $path): array
    {
        if (!file_exists($path)) {
            throw new \RuntimeException("Markdown file not found: {$path}");
        }

        $raw = file_get_contents($path);
        return $this->parse($raw);
    }

    /** Parse front matter YAML + markdown body */
    public function parse(string $raw): array
    {
        $meta = [];
        $content = $raw;

        if (str_starts_with($raw, '---')) {
            $parts = explode('---', $raw, 3);
            if (count($parts) >= 3) {
                $meta = $this->parseFrontMatter($parts[1]);
                $content = $parts[2];
            }
        }

        return [
            'meta' => $meta,
            'html' => $this->converter->convert(trim($content))->getContent(),
        ];
    }

    private function parseFrontMatter(string $yaml): array
    {
        $result = [];
        foreach (explode("\n", trim($yaml)) as $line) {
            $line = trim($line);
            if (empty($line)) continue;

            if (str_contains($line, ':')) {
                [$key, $value] = explode(':', $line, 2);
                $result[trim($key)] = trim($value);
            }
        }
        return $result;
    }

    /** Render inline markdown string to HTML */
    public function render(string $markdown): string
    {
        return $this->converter->convert($markdown)->getContent();
    }
}
