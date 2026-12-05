<?php

declare(strict_types=1);

namespace Nezaniel\ComponentView\BaseComponents\Presentation\Block\Stylesheet;

use Neos\Flow\Annotations as Flow;
use PackageFactory\ComponentEngine\ArtifactTraversal;
use PackageFactory\ComponentEngine\ComponentInterface;

#[Flow\Proxy(false)]
final readonly class InlineStylesheet implements ComponentInterface
{
    use ArtifactTraversal;

    public function __construct(
        private string $content
    ) {
    }

    public function render(): string
    {
        return '<style>' . $this->content . '</style>';
    }
}
