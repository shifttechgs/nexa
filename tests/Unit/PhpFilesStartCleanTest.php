<?php

namespace Tests\Unit;

use PHPUnit\Framework\TestCase;
use RecursiveDirectoryIterator;
use RecursiveIteratorIterator;

/**
 * Any byte before "<?php" in a file PHP loads on every request is sent before Laravel's
 * headers. The site then sets no cookies, so every form post fails with "Page Expired".
 */
class PhpFilesStartCleanTest extends TestCase
{
    public function test_no_output_before_the_opening_tag(): void
    {
        $root = dirname(__DIR__, 2);
        $bad = [];

        foreach (['app', 'bootstrap', 'config', 'database', 'public', 'routes'] as $dir) {
            $files = new RecursiveIteratorIterator(new RecursiveDirectoryIterator("$root/$dir", RecursiveDirectoryIterator::SKIP_DOTS));

            foreach ($files as $file) {
                $path = $file->getPathname();
                if (! str_ends_with($path, '.php') || str_contains($path, DIRECTORY_SEPARATOR.'cache'.DIRECTORY_SEPARATOR)) {
                    continue;
                }

                $contents = file_get_contents($path);
                if (! str_starts_with($contents, '<?php') || preg_match('/\?>\s*$/', $contents)) {
                    $bad[] = substr($path, strlen($root) + 1);
                }
            }
        }

        $this->assertSame([], $bad, 'These files print something before or after their PHP code.');
    }
}
