<?php

declare(strict_types=1);

namespace App;

use CoolMS\Core\Bundle\Module\DisabledBundles;
use Symfony\Bundle\FrameworkBundle\Kernel\MicroKernelTrait;
use Symfony\Component\DependencyInjection\ContainerBuilder;
use Symfony\Component\HttpKernel\Kernel as BaseKernel;

use function in_array;

class Kernel extends BaseKernel
{
    use MicroKernelTrait {
        registerBundles as private listedBundles;
    }

    /**
     * The bundles of config/bundles.php without those that `coolms:module:remove` switched off. Their lines stay in that
     * file, and `coolms:module:restore` brings them back. It is done here and not in that file, because Flex writes that
     * file anew when a package brings a bundle.
     */
    public function registerBundles(): iterable
    {
        $off = $this->disabledBundles()->all();
        foreach ($this->listedBundles() as $bundle) {
            if (!in_array($bundle::class, $off, true)) {
                yield $bundle;
            }
        }
    }

    /** In development the container is built anew as soon as the list of what is switched off changes. */
    protected function build(ContainerBuilder $container): void
    {
        $container->addResource(new DisabledBundlesResource($this->disabledBundles()));
    }

    private function disabledBundles(): DisabledBundles
    {
        return new DisabledBundles($this->getProjectDir());
    }
}
