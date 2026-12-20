<?php

declare(strict_types=1);

namespace Masilia\IbexaAi\Ibexa\Field\Input;

use Ibexa\Contracts\Core\Repository\Values\ContentType\FieldDefinition;
use Masilia\Contracts\IbexaSeo\FieldType\Value;
use Masilia\Contracts\IbexaSeo\Meta;
use Masilia\IbexaAi\Ibexa\Field\FieldTypes;

/**
 * Converts what the model gives into a Value of the SEO metas field (`novaseometas`; {@see MasiliaSeoMetasInput} is the same for `masilia_seo_metas`): a JSON object with the meta names as keys and their content as values,
 *   { "title": "Page Title", "description": "A description", "og:image": "/var/site/storage/images/logo.jpg" }
 * Each one becomes a Meta of the field, as the editing form of masilia/ibexa-seo stores it. The content of a meta is kept as it is given:
 * choosing an image is the editor's, this does not search the library for one.
 *
 * Only registered when masilia/ibexa-seo is installed (see MasiliaIbexaAiExtension).
 *
 * @internal
 */
readonly class NovaSeoMetasInput implements FieldInput
{
    public function getFieldTypeIdentifier(): string
    {
        return FieldTypes::NOVASEOMETAS;
    }

    public function transform(FieldDefinition $fieldDef, mixed $value): mixed
    {
        if (!is_array($value)) {
            return $value;
        }

        $metas = [];
        foreach ($value as $metaName => $metaContent) {
            if (!is_string($metaName)) {
                continue;
            }

            $meta = new Meta();
            $meta->setName($metaName);
            $meta->setContent(is_string($metaContent) ? $metaContent : '');
            $meta->setFieldType('text');
            $metas[] = $meta;
        }

        return new Value($metas);
    }
}
