<?php

declare(strict_types=1);

namespace Masilia\IbexaAi\Ibexa\Field;

/**
 * Canonical identifiers for every Ibexa field type the AI assistant
 * touches. Mirrors {@see \Masilia\Bundle\IbexaAi\Client\ProviderId}: bare
 * string constants so that stringly-typed branches like
 * `if ($ctx->fieldType === 'ezmatrix')` become
 * `if ($ctx->fieldType === FieldTypes::Ezmatrix)`.
 *
 * Two groups of field types live here:
 *  - **AI-targeted** (the 7 the modal can act on directly: both identifiers of the SEO metas count):
 *    {@see EZSTRING}, {@see EZTEXT}, {@see EZRICHTEXT},
 *    {@see NOVASEOMETAS} (and {@see SEOMETAS}, its new identifier), {@see EZMATRIX}, {@see EZIMAGE}. These are the field types
 *    the React SPA exposes the "AI" button on.
 *  - **Sibling-field context** (the rest): the stringifiers
 *    registered against these produce readable text for the AI prompt
 *    context block, but the modal does not target them directly.
 *
 * Keep the string value in lockstep with the Ibexa core field-type
 * identifier (the string that appears in
 * `FieldDefinition::fieldTypeIdentifier` and that
 * {@see FieldValueStringifier::getSupportedFieldTypes()}
 * returns). Drift here breaks stringifier dispatch.
 *
 * @internal
 */
final class FieldTypes
{
    public const string STRING = 'ibexa_string';
    public const string TEXT = 'ibexa_text';
    public const string RICHTEXT = 'ibexa_richtext';
    public const string NOVASEOMETAS = 'novaseometas';
    public const string SEOMETAS = 'masilia_seo_metas';
    public const string MATRIX = 'ibexa_matrix';

    public const string AUTHOR = 'ibexa_author';
    public const string COUNTRY = 'ibexa_country';
    public const string IMAGE = 'ibexa_image';
    public const string IMAGEASSET = 'ibexa_image_asset';
    public const string BINARYFILE = 'ibexa_binary_file';
    public const string MEDIA = 'ibexa_media';
    public const string KEYWORD = 'ibexa_keyword';
    public const string GMAPLOCATION = 'ibexa_gmap_location';
    public const string OBJECTRELATION = 'ibexa_object_relation';
    public const string OBJECTRELATIONLIST = 'ibexa_object_relation_list';
    public const string SELECTION = 'ibexa_selection';
    public const string TAGS = 'ibexa_taxonomy_entry_assignment';

    /**
     * Field types the AI modal exposes the "AI" button on.
     *
     * @return list<string>
     */
    public static function aiTargeted(): array
    {
        return [
            self::STRING,
            self::TEXT,
            self::RICHTEXT,
            self::NOVASEOMETAS,
            self::SEOMETAS,
            self::MATRIX,
            self::IMAGE,
        ];
    }
}
