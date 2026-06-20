<?php

namespace App\Services;

use PhpOffice\PhpWord\IOFactory;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Str;

class WordCounterService
{
    /**
     * Count words in a .docx file.
     *
     * @param UploadedFile $file The uploaded .docx file
     * @param bool $excludeReferences Whether to exclude reference/bibliography sections
     * @return array{word_count: int, has_references: bool}
     */
    public function count(UploadedFile $file, bool $excludeReferences = false): array
    {
        // TODO(security): Consider CDR (Content Disarm & Reconstruction) for uploaded .docx
        // to strip macros/embedded scripts before processing.

        $phpWord = IOFactory::load($file->getRealPath(), 'Word2007');

        $allText = '';
        $referencesFound = false;
        $inReferencesSection = false;

        foreach ($phpWord->getSections() as $section) {
            foreach ($section->getElements() as $element) {
                $text = $this->extractText($element);

                // Detect reference/bibliography section
                if ($this->isReferencesHeading($text)) {
                    $referencesFound = true;
                    $inReferencesSection = true;
                }

                // Skip text if we're in the references section and exclusion is requested
                if ($excludeReferences && $inReferencesSection) {
                    continue;
                }

                $allText .= $text . ' ';
            }
        }

        $wordCount = $this->countWords($allText);

        return [
            'word_count' => $wordCount,
            'has_references' => $referencesFound,
        ];
    }

    /**
     * Extract text from a PhpWord element recursively.
     */
    private function extractText($element): string
    {
        $text = '';

        if ($element instanceof \PhpOffice\PhpWord\Element\Table) {
            foreach ($element->getRows() as $row) {
                $text .= ' ' . $this->extractText($row);
            }
        } elseif ($element instanceof \PhpOffice\PhpWord\Element\Row) {
            foreach ($element->getCells() as $cell) {
                $text .= ' ' . $this->extractText($cell);
            }
        } elseif (method_exists($element, 'getElements')) {
            foreach ($element->getElements() as $childElement) {
                $text .= ' ' . $this->extractText($childElement);
            }
        } elseif (method_exists($element, 'getText')) {
            $rawText = $element->getText();
            if (is_string($rawText)) {
                $text .= $rawText;
            } elseif (is_object($rawText) && method_exists($rawText, 'getText')) {
                $text .= $rawText->getText();
            }
        }

        return $text;
    }

    /**
     * Detect if a text line is a references/bibliography heading.
     */
    private function isReferencesHeading(string $text): bool
    {
        $text = trim($text);
        if (empty($text)) {
            return false;
        }

        // Clean up text: remove leading numbering like "1. ", "1.1 ", "Chapter 5: ", "Bab V. ", etc.
        $cleanText = preg_replace('/^(?:(?:chapter|bab)\s+\w+[:.]?\s*|[\d.]+\s*|[I|V|X|L|C|D|M]+\.?\s*)/i', '', $text);
        
        // Remove all punctuation and lowercase it
        $cleanText = preg_replace('/[\p{P}]/u', '', $cleanText);
        $cleanText = Str::lower(trim($cleanText));

        // Strict limit: Heading should be very short (under 50 characters or 5 words)
        // to avoid false matching long text paragraphs that happen to start with reference words.
        $tokens = preg_split('/\s+/u', $cleanText);
        if ($tokens === false || empty($cleanText) || strlen($cleanText) > 50 || count($tokens) > 5) {
            return false;
        }

        $headings = [
            'references',
            'reference',
            'bibliography',
            'daftar pustaka',
            'daftar referensi',
            'works cited',
            'literature cited',
            'referensi',
        ];

        return in_array($cleanText, $headings, true);
    }

    /**
     * Count words in a string, excluding extra whitespace and standalone punctuation.
     * UTF-8 compatible and mimics Microsoft Word's word count.
     */
    private function countWords(string $text): int
    {
        // Split text by any Unicode whitespace
        $tokens = preg_split('/\s+/u', trim($text));
        
        if ($tokens === false || empty($tokens)) {
            return 0;
        }

        $wordCount = 0;
        foreach ($tokens as $token) {
            // Check if the token contains at least one Unicode letter or digit
            if (preg_match('/[\p{L}\p{N}]/u', $token)) {
                $wordCount++;
            }
        }

        return $wordCount;
    }
}
