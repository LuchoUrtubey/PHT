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

namespace PHT\Xml\World\League\Season;

use PHT\Config;
use PHT\Wrapper;

class Team
{
    private $name;
    private $goalsFor;
    private $goalsAgainst;
    private $won;
    private $draw;
    private $lost;
    private $points;
    private $played;

    /**
     * @param integer $id
     * @param string $type
     */
    public function __construct(private $id, array $data, private $type)
    {
        $this->name = $data['name'];
        $this->points = $data['points'];
        $this->goalsFor = $data['goalsfor'];
        $this->goalsAgainst = $data['goalsagainst'];
        $this->won = $data['won'];
        $this->draw = $data['draw'];
        $this->lost = $data['lost'];
        $this->played = $data['played'];
    }

    /**
     * Return team id
     *
     * @return integer
     */
    public function getId()
    {
        return $this->id;
    }

    /**
     * Get team details
     *
     * @return \PHT\Xml\Team\Senior|\PHT\Xml\Team\Youth
     */
    public function getTeam()
    {
        if ($this->type == Config\Config::SENIOR) {
            return Wrapper\Team\Senior::team($this->getId());
        } elseif ($this->type == Config\Config::YOUTH) {
            return Wrapper\Team\Youth::team($this->getId());
        }
        return null;
    }

    /**
     * Return team name
     *
     * @return string
     */
    public function getName()
    {
        return $this->name;
    }

    /**
     * Return points number
     *
     * @return integer
     */
    public function getPoints()
    {
        return $this->points;
    }

    /**
     * Return goals for team
     *
     * @return integer
     */
    public function getGoalsFor()
    {
        return $this->goalsFor;
    }

    /**
     * Return goals against team
     *
     * @return integer
     */
    public function getGoalsAgainst()
    {
        return $this->goalsAgainst;
    }

    /**
     * Return goal average
     *
     * @return integer
     */
    public function getGoalAverage(): int|float
    {
        return $this->getGoalsFor() - $this->getGoalsAgainst();
    }

    /**
     * Return number of won matches
     *
     * @return integer
     */
    public function getWon()
    {
        return $this->won;
    }

    /**
     * Return number of draw
     *
     * @return integer
     */
    public function getDraw()
    {
        return $this->draw;
    }

    /**
     * Return number of lost matches
     *
     * @return integer
     */
    public function getLost()
    {
        return $this->lost;
    }

    /**
     * Return number of played matches
     *
     * @return integer
     */
    public function getNumberPlayedMatches()
    {
        return $this->played;
    }
}
