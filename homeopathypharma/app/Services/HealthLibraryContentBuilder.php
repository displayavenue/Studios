<?php

namespace App\Services;

class HealthLibraryContentBuilder
{
    /**
     * Build a clear, medium-length educational article body.
     *
     * @param  list<string>  $sections
     */
    public function build(string $title, string $intro, array $sections, string $closing): string
    {
        $parts = [$intro, ''];
        foreach ($sections as $heading => $paragraphs) {
            if (is_int($heading)) {
                $parts[] = $paragraphs;
                $parts[] = '';

                continue;
            }
            $parts[] = $heading;
            $parts[] = '';
            foreach ((array) $paragraphs as $p) {
                $parts[] = $p;
                $parts[] = '';
            }
        }
        $parts[] = $closing;
        $parts[] = '';
        $parts[] = 'This guide is educational and is not a personal diagnosis or treatment plan. If symptoms are severe, sudden, or worrying, seek urgent medical care. For individualised homeopathy support, book a consult with a published doctor on HOMEOPATHY PHARMA.';

        return trim(implode("\n", array_filter($parts, fn ($line) => $line !== null)));
    }

    public function estimateMinutes(string $body): int
    {
        return max(3, min(8, (int) ceil(str_word_count(strip_tags($body)) / 200)));
    }
}
