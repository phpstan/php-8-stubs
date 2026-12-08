<?php 

/** @generate-class-entries */
/**
 * @not-serializable
 * @strict-properties
 */
#[\Since('8.6')]
final class IntlNumberRangeFormatter
{
    #if U_ICU_VERSION_MAJOR_NUM >= 63
    /** @cvalue UNUM_RANGE_COLLAPSE_AUTO */
    public const int COLLAPSE_AUTO = UNKNOWN;
    #if U_ICU_VERSION_MAJOR_NUM >= 63
    /** @cvalue UNUM_RANGE_COLLAPSE_NONE */
    public const int COLLAPSE_NONE = UNKNOWN;
    #if U_ICU_VERSION_MAJOR_NUM >= 63
    /** @cvalue UNUM_RANGE_COLLAPSE_UNIT */
    public const int COLLAPSE_UNIT = UNKNOWN;
    #if U_ICU_VERSION_MAJOR_NUM >= 63
    /** @cvalue UNUM_RANGE_COLLAPSE_ALL */
    public const int COLLAPSE_ALL = UNKNOWN;
    #if U_ICU_VERSION_MAJOR_NUM >= 63
    /** @cvalue UNUM_IDENTITY_FALLBACK_SINGLE_VALUE */
    public const int IDENTITY_FALLBACK_SINGLE_VALUE = UNKNOWN;
    #if U_ICU_VERSION_MAJOR_NUM >= 63
    /** @cvalue UNUM_IDENTITY_FALLBACK_APPROXIMATELY_OR_SINGLE_VALUE */
    public const int IDENTITY_FALLBACK_APPROXIMATELY_OR_SINGLE_VALUE = UNKNOWN;
    #if U_ICU_VERSION_MAJOR_NUM >= 63
    /** @cvalue UNUM_IDENTITY_FALLBACK_APPROXIMATELY */
    public const int IDENTITY_FALLBACK_APPROXIMATELY = UNKNOWN;
    #if U_ICU_VERSION_MAJOR_NUM >= 63
    /** @cvalue UNUM_IDENTITY_FALLBACK_RANGE */
    public const int IDENTITY_FALLBACK_RANGE = UNKNOWN;
    #if U_ICU_VERSION_MAJOR_NUM >= 63
    #else
    public const int COLLAPSE_AUTO = 0;
    #if U_ICU_VERSION_MAJOR_NUM >= 63
    #else
    public const int COLLAPSE_NONE = 1;
    #if U_ICU_VERSION_MAJOR_NUM >= 63
    #else
    public const int COLLAPSE_UNIT = 2;
    #if U_ICU_VERSION_MAJOR_NUM >= 63
    #else
    public const int COLLAPSE_ALL = 3;
    #if U_ICU_VERSION_MAJOR_NUM >= 63
    #else
    public const int IDENTITY_FALLBACK_SINGLE_VALUE = 0;
    #if U_ICU_VERSION_MAJOR_NUM >= 63
    #else
    public const int IDENTITY_FALLBACK_APPROXIMATELY_OR_SINGLE_VALUE = 1;
    #if U_ICU_VERSION_MAJOR_NUM >= 63
    #else
    public const int IDENTITY_FALLBACK_APPROXIMATELY = 2;
    #if U_ICU_VERSION_MAJOR_NUM >= 63
    #else
    public const int IDENTITY_FALLBACK_RANGE = 3;
    private function __construct()
    {
    }
    public static function createFromSkeleton(string $skeleton, string $locale, int $collapse, int $identityFallback): IntlNumberRangeFormatter
    {
    }
    public function format(float|int $start, float|int $end): string
    {
    }
    public function getErrorCode(): int
    {
    }
    public function getErrorMessage(): string
    {
    }
}