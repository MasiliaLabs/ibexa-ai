<?php

declare(strict_types=1);

namespace Masilia\IbexaAi\Ibexa\Field\Input;

use Masilia\IbexaAi\Ibexa\Field\FieldTypes;

/**
 * The SEO metas field under its new identifier, `masilia_seo_metas` (`masilia:seo:migrate-field-type` of masilia/ibexa-seo moves a
 * project from `novaseometas` to it): the same value, so the same conversion.
 *
 * @internal
 */
readonly class MasiliaSeoMetasInput extends NovaSeoMetasInput
{
    public function getFieldTypeIdentifier(): string
    {
        return FieldTypes::SEOMETAS;
    }
}
