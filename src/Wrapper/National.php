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

class National
{
    /**
     * @param integer $id
     */
    public static function team($id): \PHT\Xml\Team\National
    {
        $url = Network\Request::buildUrl(['file' => 'nationalteamdetails', 'teamID' => $id, 'version' => Config\Version::NATIONALTEAMDETAILS]);
        return new Xml\Team\National(Network\Request::fetchUrl($url));
    }

    /**
     * @param boolean $u20
     */
    public static function teams($u20 = false): \PHT\Xml\National\Teams
    {
        $url = Network\Request::buildUrl(['file' => 'nationalteams', 'leagueOfficeTypeID' => ($u20 ? 4 : 2), 'version' => Config\Version::NATIONALTEAMS]);
        return new Xml\National\Teams(Network\Request::fetchUrl($url));
    }

    /**
     * @param integer $teamId
     */
    public static function players($teamId): \PHT\Xml\National\Players
    {
        $url = Network\Request::buildUrl(['file' => 'nationalplayers', 'actionType' => 'view', 'teamID' => $teamId, 'version' => Config\Version::NATIONALPLAYERS]);
        return new Xml\National\Players(Network\Request::fetchUrl($url));
    }

    /**
     * @param boolean $u20
     */
    public static function matches($u20 = false): \PHT\Xml\National\Matches
    {
        $url = Network\Request::buildUrl(['file' => 'nationalteammatches', 'leagueOfficeTypeID' => ($u20 ? 4 : 2), 'version' => Config\Version::NATIONALTEAMMATCHES]);
        return new Xml\National\Matches(Network\Request::fetchUrl($url));
    }
}
