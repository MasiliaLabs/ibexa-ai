<?php

declare(strict_types=1);

namespace Masilia\IbexaAi\Os\Capability\Url;

use Masilia\Contracts\IbexaAi\Os\CapabilityResult;
use Masilia\Contracts\IbexaAi\Os\Risk;
use Masilia\IbexaAi\Os\Capability\RepositoryCapability;

/** @internal */
final class LinkListCapability extends RepositoryCapability
{
    public function name(): string
    {
        return 'url.link.list';
    }

    public function summary(): string
    {
        return 'List the external links used in contents, and whether they work.';
    }

    public function description(): string
    {
        return 'The link manager keeps every URL used in link fields and rich text. Returns url_id, the URL and whether it was found valid at the last check.';
    }

    public function inputSchema(): array
    {
        return ['type' => 'object', 'required' => [], 'properties' => ['limit' => ['type' => 'integer', 'minimum' => 1, 'maximum' => 100], 'only_broken' => ['type' => 'boolean']]];
    }

    public function risk(): Risk
    {
        return Risk::READ;
    }

    public function requires(): array
    {
        return [['url', 'view']];
    }

    public function examples(): array
    {
        return [['description' => 'Broken links', 'arguments' => ['only_broken' => true]]];
    }

    public function execute(array $arguments): CapabilityResult
    {
        $query = new \Ibexa\Contracts\Core\Repository\Values\URL\URLQuery();
        $query->filter = self::flag($arguments, 'only_broken') ? new \Ibexa\Contracts\Core\Repository\Values\URL\Query\Criterion\Validity(false) : new \Ibexa\Contracts\Core\Repository\Values\URL\Query\Criterion\MatchAll();
        $query->limit = (int) ($arguments['limit'] ?? 50);
        $result = $this->repository->getURLService()->findUrls($query);
        $rows = [];
        foreach ($result->items as $url) {
            $rows[] = ['url_id' => $url->getId(), 'url' => $url->getUrl(), 'valid' => $url->isValid()];
        }

        return CapabilityResult::ok(sprintf('%d link(s)', $result->totalCount ?? 0), ['links' => $rows, 'total' => $result->totalCount]);
    }
}
