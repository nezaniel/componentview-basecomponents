<?php

declare(strict_types=1);

namespace Nezaniel\ComponentView\BaseComponents\Presentation\Block\Link;

use Neos\Flow\Annotations as Flow;
use PackageFactory\ComponentEngine\ArtifactTraversal;
use PackageFactory\ComponentEngine\ComponentInterface;

/** @deprecated use ComponentList<Link> instead */
#[Flow\Proxy(false)]
final readonly class Links implements ComponentInterface
{
    use ArtifactTraversal;

    /**
     * @var array<int|string,Link>
     */
    private array $links;

    public function __construct(Link ...$links)
    {
        $this->links = $links;
    }

    public function render(): string
    {
        return implode('', array_map(
            fn (Link $link): string => $link->render(),
            $this->links
        ));
    }
}
