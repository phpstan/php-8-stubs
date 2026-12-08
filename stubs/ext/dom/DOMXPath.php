<?php 

#ifdef LIBXML_XPATH_ENABLED
class DOMXPath
{
    #ifdef LIBXML_XPATH_ENABLED
    public function __construct(DOMDocument $document, bool $registerNodeNS = true)
    {
    }
    #ifdef LIBXML_XPATH_ENABLED
    /**
     * @tentative-return-type
     * @return mixed
     */
    public function evaluate(string $expression, ?DOMNode $contextNode = null, bool $registerNodeNS = true)
    {
    }
    #ifdef LIBXML_XPATH_ENABLED
    /**
     * @tentative-return-type
     * @return mixed
     */
    public function query(string $expression, ?DOMNode $contextNode = null, bool $registerNodeNS = true)
    {
    }
    #ifdef LIBXML_XPATH_ENABLED
    /**
     * @tentative-return-type
     * @return bool
     */
    public function registerNamespace(string $prefix, string $namespace)
    {
    }
    #ifdef LIBXML_XPATH_ENABLED
    /**
     * @tentative-return-type
     * @return void
     */
    public function registerPhpFunctions(string|array|null $restrict = null)
    {
    }
    #ifdef LIBXML_XPATH_ENABLED
    #[\Since('8.4')]
    public function registerPhpFunctionNS(string $namespaceURI, string $name, callable $callable): void
    {
    }
    #ifdef LIBXML_XPATH_ENABLED
    #[\Since('8.4')]
    public static function quote(string $str): string
    {
    }
}