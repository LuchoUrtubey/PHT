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

namespace PHT\Xml\Team\Transfer;

use PHT\Xml;
use PHT\Config;
use PHT\Utils;
use PHT\Wrapper;

class Bids extends Xml\File
{
    /**
     * @param string $xml
     * @param integer $type
     */
    public function __construct($xml, private $type = null)
    {
        parent::__construct($xml);
    }

    /**
     * Return team id
     *
     * @return integer
     */
    public function getTeamId()
    {
        return $this->getXml()->getElementsByTagName('TeamId')->item(0)->nodeValue;
    }

    /**
     * Return team
     *
     * @return \PHT\Xml\Team\Senior
     */
    public function getTeam()
    {
        return Wrapper\Team\Senior::team($this->getTeamId());
    }

    /**
     * Return number of bids
     *
     * @return integer
     */
    public function getBidNumber()
    {
        if ($this->type === null) {
            return $this->getXml()->getElementsByTagName('BidItem')->length;
        }
        $xpath = new \DOMXPath($this->getXml());
        return $xpath->query('//BidItems[@TrackingTypeID="' . $this->type . '"]/BidItem')->length;
    }

    /**
     * Return bid object
     *
     * @param integer $index
     * @return \PHT\Xml\Player\Bid
     */
    public function getBid($index): ?\PHT\Xml\Player\Bid
    {
        $index = (int)round($index);
        
        if ($index >= Config\Config::$forIndex && $index < ($this->getBidNumber() + Config\Config::$forIndex)) {
            $index -= Config\Config::$forIndex;
            $xpath = new \DOMXPath($this->getXml());
            
            if ($this->type === null) {
                $nodeList = $xpath->query('//BidItem');
                $node = $nodeList?->item($index);
                $type = $node?->parentNode?->attributes?->getNamedItem('TrackingTypeID')?->nodeValue;
            } else {
                $nodeList = $xpath->query('//BidItems[@TrackingTypeID="' . $this->type . '"]/BidItem');
                $node = $nodeList?->item($index);
                $type = $this->type;
            }

            if ($node === null) {
                return null;
            }

            $doc = $node->ownerDocument;
            $typeNode = $doc->createElement('Type', (string)$type);
            $node->appendChild($typeNode);
            
            $bid = new \DOMDocument('1.0', 'UTF-8');
            $bid->appendChild($bid->importNode($node, true));
            
            return new Xml\Player\Bid($bid);
        }
        return null;
    }
    /**
     * Return iterator of bid objects
     *
     * @return \PHT\Xml\Player\Bid[]
     */
    public function getBids()
    {
        $xpath = new \DOMXPath($this->getXml());
        $bidDoc = new \DOMDocument('1.0', 'UTF-8');
        
        if ($this->type === null) {
            $nodeList = $xpath->query('//BidItem');
            foreach ($nodeList as $node) {
                $trackingType = $node?->parentNode?->attributes?->getNamedItem('TrackingTypeID')?->nodeValue;
                $typeNode = $bidDoc->createElement('Type', (string)$trackingType);
                $node->appendChild($typeNode);
            }
        } else {
            $nodeList = $xpath->query('//BidItems[@TrackingTypeID="' . $this->type . '"]/BidItem');
            foreach ($nodeList as $node) {
                $typeNode = $bidDoc->createElement('Type', (string)$this->type);
                $node->appendChild($typeNode);
            }
        }

        foreach ($nodeList as $node) {
            $importedNode = $bidDoc->importNode($node, true);
            $bidDoc->appendChild($importedNode);
        }

        $nodes = $bidDoc->getElementsByTagName('BidItem');
        return new Utils\XmlIterator($nodes, 'Xml\Player\Bid');
    }

    /**
     * Ignore a transfer or a category of transfers
     *
     * @param integer $transferId
     * @param integer $category Only values 5 (hotlisted), 8 (losing bids) and 9 (finished) are allowed.
     */
    public function ignoreTransfer($transferId = null, $category = null): void
    {
        Wrapper\Player\Senior::ignoretransfer($transferId, $category);
    }

    /**
     * Delete finished transfers
     */
    public function deleteFinishedTransfers(): void
    {
        Wrapper\Team\Senior::deletetransfers($this->getTeamId());
    }
}
