<?php

namespace Tests\Unit;

use PHPUnit\Framework\TestCase;

class LanguageFilesDuplicateKeysTest extends TestCase
{
    public function test_no_duplicate_keys_in_language_files()
    {
        // repo root is two levels up from tests/Unit/
        $baseDir = dirname(__DIR__, 2);

        $langPaths = [
            $baseDir . '/resources/lang/en',
            $baseDir . '/resources/lang/nl',
        ];

        $errors = [];

        foreach ($langPaths as $langPath) {
            foreach (glob($langPath . '/*.php') as $file) {
                $content = file_get_contents($file);
                preg_match_all("/^\s*'([^']+)'\s*=>/m", $content, $matches);
                $keys = $matches[1];
                $seen = [];
                $duplicates = [];
                foreach ($keys as $key) {
                    if (in_array($key, $seen)) {
                        $duplicates[] = $key;
                    } else {
                        $seen[] = $key;
                    }
                }
                if (!empty($duplicates)) {
                    $errors[] = basename($file) . ': ' . implode(', ', array_unique($duplicates));
                }
            }
        }

        $this->assertEmpty(
            $errors,
            'Duplicate keys found in language files: ' . implode('; ', $errors)
        );
    }
}
