<?php

namespace ErnestDefoe\OnAir\Tests\integration;

use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;

/**
 * The namespace was Ernestdefoe\OnAir\ before it became ErnestDefoe\OnAir\. A fresh PHP process (nothing loaded yet, as for a
 * queued job or another extension's first reference) must still load the old spelling, as the same class.
 */
class NamespaceCompatTest extends TestCase
{
    #[Test]
    public function the_old_namespace_still_loads_as_the_same_class(): void
    {
        $code = 'require '.var_export(dirname(__DIR__, 2).'/vendor/autoload.php', true).';'
            .' $old = '.var_export('Ernestdefoe\OnAir\LiveUsers', true).';'
            .' echo class_exists($old) ? (new ReflectionClass($old))->getName() : "missing";';
        exec(escapeshellarg(PHP_BINARY).' -r '.escapeshellarg($code), $out, $rc);

        $this->assertSame(0, $rc);
        $this->assertSame(\ErnestDefoe\OnAir\LiveUsers::class, implode('', $out));
    }
}
