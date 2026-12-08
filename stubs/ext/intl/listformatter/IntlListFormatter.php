<?php 

/** @generate-class-entries */
/**
 * @not-serializable
 * @strict-properties
 */
#[\Since('8.5')]
final class IntlListFormatter
{
    #if U_ICU_VERSION_MAJOR_NUM >= 67
    /** @cvalue ULISTFMT_TYPE_AND */
    #[\Until('8.6')]
    public const int TYPE_AND = UNKNOWN;
    #if U_ICU_VERSION_MAJOR_NUM >= 67
    #else
    /** @cvalue INTL_LISTFORMATTER_FALLBACK_TYPE_AND */
    #[\Since('8.6')]
    public const int TYPE_AND = UNKNOWN;
    #if U_ICU_VERSION_MAJOR_NUM >= 67
    #else
    /** @cvalue INTL_LISTFORMATTER_FALLBACK_TYPE_AND */
    public const int TYPE_AND = UNKNOWN;
    #if U_ICU_VERSION_MAJOR_NUM >= 67
    /** @cvalue ULISTFMT_TYPE_OR */
    public const int TYPE_OR = UNKNOWN;
    #if U_ICU_VERSION_MAJOR_NUM >= 67
    /** @cvalue ULISTFMT_TYPE_UNITS */
    public const int TYPE_UNITS = UNKNOWN;
    #if U_ICU_VERSION_MAJOR_NUM >= 67
    /** @cvalue ULISTFMT_WIDTH_WIDE */
    #[\Until('8.6')]
    public const int WIDTH_WIDE = UNKNOWN;
    #if U_ICU_VERSION_MAJOR_NUM >= 67
    #else
    /** @cvalue INTL_LISTFORMATTER_FALLBACK_WIDTH_WIDE */
    #[\Since('8.6')]
    public const int WIDTH_WIDE = UNKNOWN;
    #if U_ICU_VERSION_MAJOR_NUM >= 67
    #else
    /** @cvalue INTL_LISTFORMATTER_FALLBACK_WIDTH_WIDE */
    public const int WIDTH_WIDE = UNKNOWN;
    #if U_ICU_VERSION_MAJOR_NUM >= 67
    /** @cvalue ULISTFMT_WIDTH_SHORT */
    public const int WIDTH_SHORT = UNKNOWN;
    #if U_ICU_VERSION_MAJOR_NUM >= 67
    /** @cvalue ULISTFMT_WIDTH_NARROW */
    public const int WIDTH_NARROW = UNKNOWN;
    public function __construct(string $locale, int $type = IntlListFormatter::TYPE_AND, int $width = IntlListFormatter::WIDTH_WIDE)
    {
    }
    public function format(array $strings): string|false
    {
    }
    public function getErrorCode(): int
    {
    }
    public function getErrorMessage(): string
    {
    }
}