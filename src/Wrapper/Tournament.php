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

namespace PHT\Wrapper;

use PHT\Xml;
use PHT\Config;
use PHT\Network;

class Tournament
{
    /**
     * @param integer $teamId
     */
    public static function listing($teamId = null): \PHT\Xml\Tournaments\Listing
    {
        $params = ['file' => 'tournamentlist', 'version' => Config\Version::TOURNAMENTLIST];
        if ($teamId !== null) {
            $params['teamId'] = $teamId;
        }
        $url = Network\Request::buildUrl($params);
        return new Xml\Tournaments\Listing(Network\Request::fetchUrl($url));
    }

    /**
     * @param integer $tournamentId
     * @param integer $season
     */
    public static function tournament($tournamentId, $season = null): \PHT\Xml\Tournaments\Tournament
    {
        $params = ['file' => 'tournamentdetails', 'tournamentId' => $tournamentId, 'version' => Config\Version::TOURNAMENTDETAILS];
        if ($season !== null) {
            $params['season'] = $season;
        }
        $url = Network\Request::buildUrl($params);
        return new Xml\Tournaments\Tournament(Network\Request::fetchUrl($url));
    }

    /**
     * @param integer $tournamentId
     * @param integer $season
     * @param integer $worldcupRound (only for worldcup tournament)
     */
    public static function league($tournamentId, $season = null, $worldcupRound = null): \PHT\Xml\Tournaments\League
    {
        $params = ['file' => 'tournamentleaguetables', 'tournamentId' => $tournamentId, 'version' => Config\Version::TOURNAMENTLEAGUETABLES];
        if ($season !== null) {
            $params['season'] = $season;
        }
        if ($worldcupRound !== null) {
            $params['worldCupRound'] = $worldcupRound;
        }
        $url = Network\Request::buildUrl($params);
        return new Xml\Tournaments\League(Network\Request::fetchUrl($url));
    }

    /**
     * @param integer $tournamentId
     * @param integer $season
     * @param integer $round
     */
    public static function matches($tournamentId, $season = null, $round = null): \PHT\Xml\Tournaments\Matches
    {
        $params = ['file' => 'tournamentfixtures', 'tournamentId' => $tournamentId, 'version' => Config\Version::TOURNAMENTFIXTURES];
        if ($season !== null) {
            $params['season'] = $season;
        }
        if ($round !== null) {
            $params['matchRound'] = $round;
        }
        $url = Network\Request::buildUrl($params);
        return new Xml\Tournaments\Matches(Network\Request::fetchUrl($url));
    }

    /**
     * @param integer $teamId
     */
    public static function ladders($teamId = null): \PHT\Xml\Tournaments\Ladders\Listing
    {
        $params = ['file' => 'ladderlist', 'version' => Config\Version::LADDERLIST];
        if ($teamId !== null) {
            $params['teamId'] = $teamId;
        }
        $url = Network\Request::buildUrl($params);
        return new Xml\Tournaments\Ladders\Listing(Network\Request::fetchUrl($url), $teamId);
    }

    /**
     * @param integer $ladderId
     * @param integer $teamId
     * @param integer $page
     * @param integer $size
     */
    public static function ladder($ladderId, $teamId = null, $page = 0, $size = 25): \PHT\Xml\Tournaments\Ladders\Ladder
    {
        $params = ['file' => 'ladderdetails', 'ladderId' => $ladderId, 'version' => Config\Version::LADDERDETAILS, 'pageindex' => $page, 'pagesize' => $size];
        if ($teamId !== null) {
            $params['teamId'] = $teamId;
        }
        $url = Network\Request::buildUrl($params);
        return new Xml\Tournaments\Ladders\Ladder(Network\Request::fetchUrl($url), $teamId);
    }
}
