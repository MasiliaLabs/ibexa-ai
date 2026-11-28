<?php

declare(strict_types=1);

namespace Masilia\IbexaAi\Ibexa\Field\Text;

use Ibexa\AdminUi\Form\DataTransformer\FieldType\ImageValueTransformer;
use Ibexa\Contracts\Core\Repository\Values\Content\Field;
use Ibexa\Contracts\Core\Repository\Values\ContentType\FieldDefinition;
use Masilia\IbexaAi\Ibexa\Field\FieldTypes;
use Masilia\IbexaAi\Ibexa\Field\Text\FieldValueStringifier;

final class FileStringifier implements FieldValueStringifier
{
    public static function getSupportedFieldTypes(): array
    {
        return [FieldTypes::IMAGE, FieldTypes::IMAGEASSET, FieldTypes::BINARYFILE, FieldTypes::MEDIA];
    }

    public function toString(Field $field, FieldDefinition $fieldDefinition): string
    {
        // The value of an image, of a file or of a media: the properties that they have in common are the ones that are read.
        $value = $field->getValue();

        $fileName = property_exists($value, 'fileName') && is_string($value->fileName) ? $value->fileName : '';
        if ($fileName === '') {
            return '';
        }

        $alternativeText = property_exists($value, 'alternativeText') && is_string($value->alternativeText) ? $value->alternativeText : '';

        return $alternativeText !== '' ? $fileName . ' (alt: ' . $alternativeText . ')' : $fileName;
    }
}
