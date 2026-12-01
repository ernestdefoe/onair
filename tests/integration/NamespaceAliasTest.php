<?php

namespace ErnestDefoe\OnAir\Tests\integration;

use Flarum\Testing\integration\TestCase;
use PHPUnit\Framework\Attributes\Test;

/**
 * Extensions written before the rename resolve OnAir's shared services as Ernestdefoe\OnAir\…
 * (lower-case d). Container keys are case-sensitive, so the provider aliases the old spelling.
 */
class NamespaceAliasTest extends TestCase
{
    #[Test]
    public function the_old_spelling_resolves_the_same_shared_instance(): void
    {
        $this->extension('ernestdefoe-onair');
        $container = $this->app()->getContainer();

        $this->assertSame(
            $container->make(\ErnestDefoe\OnAir\Provider\ProviderManager::class),
            $container->make('Ernestdefoe\\OnAir\\Provider\\ProviderManager')
        );
    }
}
