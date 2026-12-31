<?php

namespace Database\Seeders\Concerns;








trait ParsesInfoPage
{
    private function extractBetween(string $html, string $start, string $end): string
    {
        $startPos = strpos($html, $start) + strlen($start);
        $endPos = strpos($html, $end, $startPos);

        return trim(substr($html, $startPos, $endPos - $startPos));
    }

    private function resolveRoutes(string $html): string
    {
        return preg_replace_callback(
            '/\{\{\s*route\(\'([^\']+)\'\)\s*\}\}/',
            fn($m) => route($m[1]),
            $html
        );
    }

    private function bodyFromBladeFile(string $bladeRelativePath): string
    {
        $html = file_get_contents(resource_path('views/' . $bladeRelativePath));
        $inner = $this->extractBetween($html, '<div class="sh-text">', '</div>');

        return $this->resolveRoutes($inner);
    }
}
