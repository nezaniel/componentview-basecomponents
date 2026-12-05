<?php

declare(strict_types=1);

namespace Nezaniel\ComponentView\BaseComponents\Presentation\Block\Link;

use Neos\Flow\Annotations as Flow;
use PackageFactory\ComponentEngine\ArtifactTraversal;
use PackageFactory\ComponentEngine\ComponentInterface;
use Psr\Http\Message\UriInterface;

#[Flow\Proxy(false)]
final readonly class Link implements ComponentInterface
{
    use ArtifactTraversal;

    public function __construct(
        private UriInterface $uri,
        private LinkTarget $linkTarget,
        private string|ComponentInterface $content,
        private bool $download = false,
    ) {
    }

    public function render(): string
    {
        return '
            <a href="' . $this->uri . '" target="' . $this->linkTarget->value . '"' . $this->linkTarget->getRel()
            . ($this->download ? ' download' : '')
            . '">'
                . ($this->content instanceof ComponentInterface ? $this->content->render() : $this->content)
            . '</a>';
    }
}
