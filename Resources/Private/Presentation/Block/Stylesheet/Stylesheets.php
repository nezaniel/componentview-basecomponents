<?php

declare(strict_types=1);

namespace Nezaniel\ComponentView\BaseComponents\Presentation\Block\Stylesheet;

use Neos\Flow\Annotations as Flow;
use PackageFactory\ComponentEngine\ArtifactTraversal;
use PackageFactory\ComponentEngine\ComponentInterface;

/** @deprecated use ComponentList<Stylesheet> instead */
#[Flow\Proxy(false)]
final readonly class Stylesheets implements ComponentInterface
{
    use ArtifactTraversal;

    /**
     * @param array<int|string,Stylesheet|InlineStylesheet> $stylesheets
     */
    private function __construct(
        public array $stylesheets
    ) {
    }

    public static function list(Stylesheet|InlineStylesheet ...$stylesheets): self
    {
        return new self($stylesheets);
    }

    public function union(self $other): self
    {
        return new self(array_merge($this->stylesheets, $other->stylesheets));
    }

    public function render(): string
    {
        return implode(
            '',
            array_map(
                fn (Stylesheet|InlineStylesheet $stylesheet): string => $stylesheet->render(),
                $this->stylesheets
            )
        );
    }
}
