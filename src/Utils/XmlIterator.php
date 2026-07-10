<?php
/**
 * PHT
 *
 * @author Telesphore
 * @link https://github.com/jetwitaussi/PHT
 * @version 3.0
 * @license "THE BEER-WARE LICENSE" (Revision 42):
 *          Telesphore wrote this file.  As long as you retain this notice you
 *          can do whatever you want with this stuff. If we meet some day, and you think
 *          this stuff is worth it, you can buy me a beer in return.
 */

namespace PHT\Utils;

class XmlIterator implements \Iterator
{
    private int $item;

    /**
     * @var mixed
     */
    private $param;

    /**
     * Create xml iterator
     *
     * @param \DOMNodeList $nodes
     * @param string $type
     * @param mixed $extraParam
     */
    public function __construct(private $nodes, private $type, $extraParam = null)
    {
        $this->item = 0;
        if ($extraParam !== null) {
            $this->param = $extraParam;
        }
    }

    /**
     * @return mixed
     */
    public function current(): mixed
    {
        $node = new \DOMDocument('1.0', 'UTF-8');
        $node->appendChild($node->importNode($this->nodes->item($this->item), true));
        if (isset($this->param)) {
            return new $this->type($node, $this->param);
        }
        return new $this->type($node);
    }

    /**
     * @return integer
     */
    public function key(): int
    {
        return $this->item;
    }

    public function next(): void
    {
        $this->item++;
    }

    public function rewind(): void
    {
        $this->item = 0;
    }

    /**
     * @return boolean
     */
    public function valid(): bool
    {
        return $this->item < $this->nodes->length;
    }
}
