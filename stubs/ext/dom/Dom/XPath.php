<?php 

namespace Dom;

#ifdef LIBXML_XPATH_ENABLED
/** @not-serializable */
#[\Since('8.4')]
final class XPath
{
    #ifdef LIBXML_XPATH_ENABLED
    public function __construct(Document $document, bool $registerNodeNS = true)
    {
    }
    #ifdef LIBXML_XPATH_ENABLED
    public function evaluate(string $expression, ?Node $contextNode = null, bool $registerNodeNS = true): null|bool|float|string|NodeList
    {
    }
    #ifdef LIBXML_XPATH_ENABLED
    public function query(string $expression, ?Node $contextNode = null, bool $registerNodeNS = true): NodeList
    {
    }
    #ifdef LIBXML_XPATH_ENABLED
    /** @implementation-alias DOMXPath::registerNamespace */
    public function registerNamespace(string $prefix, string $namespace): bool
    {
    }
    #ifdef LIBXML_XPATH_ENABLED
    /** @implementation-alias DOMXPath::registerPhpFunctions */
    public function registerPhpFunctions(string|array|null $restrict = null): void
    {
    }
    #ifdef LIBXML_XPATH_ENABLED
    /** @implementation-alias DOMXPath::registerPhpFunctionNS */
    public function registerPhpFunctionNS(string $namespaceURI, string $name, callable $callable): void
    {
    }
    #ifdef LIBXML_XPATH_ENABLED
    /** @implementation-alias DOMXPath::quote */
    public static function quote(string $str): string
    {
    }
}