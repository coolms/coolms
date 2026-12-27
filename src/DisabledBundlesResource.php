<?php

declare(strict_types=1);

namespace App;

use CoolMS\Core\Bundle\Module\DisabledBundles;
use Symfony\Component\Config\Resource\SelfCheckingResourceInterface;
use Symfony\Component\DependencyInjection\Attribute\Exclude;

/**
 * Tells the container that it is out of date when the list of switched off bundles is not the one it was built with.
 *
 * It compares the list and not the time of its file: that time counts whole seconds, and a web server may still read the
 * list of a moment ago, so a container could be built with the old list and look newer than the new one.
 */
#[Exclude]
final readonly class DisabledBundlesResource implements SelfCheckingResourceInterface
{
    /** @var list<string> */
    private array $builtWith;

    public function __construct(private DisabledBundles $list)
    {
        $this->builtWith = $list->all();
    }

    public function isFresh(int $timestamp): bool
    {
        return $this->list->all() === $this->builtWith;
    }

    public function __toString(): string
    {
        return self::class . ' ' . $this->list->path();
    }
}
