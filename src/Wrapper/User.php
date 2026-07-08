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

class User
{
    /**
     * @param integer $userId
     */
    public static function user($userId = null): \PHT\Xml\User
    {
        $params = ['file' => 'managercompendium', 'version' => Config\Version::MANAGERCOMPENDIUM];
        if ($userId !== null) {
            $params['userId'] = $userId;
        }
        $url = Network\Request::buildUrl($params);
        return new Xml\User(Network\Request::fetchUrl($url));
    }

    /**
     * @param integer $teamId
     */
    public static function club($teamId = null): \PHT\Xml\Club
    {
        $params = ['file' => 'club', 'version' => Config\Version::CLUB];
        if ($teamId !== null) {
            $params['teamId'] = $teamId;
        }
        $url = Network\Request::buildUrl($params);
        return new Xml\Club(Network\Request::fetchUrl($url));
    }

    /**
     * @param integer $userId
     */
    public static function achievements($userId = null): \PHT\Xml\User\Achievements
    {
        $params = ['file' => 'achievements', 'version' => Config\Version::ACHIEVEMENTS];
        if ($userId !== null) {
            $params['userID'] = $userId;
        }
        $url = Network\Request::buildUrl($params);
        return new Xml\User\Achievements(Network\Request::fetchUrl($url));
    }

    /**
     * @param integer $type
     */
    public static function bookmarks($type = Config\Config::BOOKMARK_ALL): \PHT\Xml\User\Bookmarks
    {
        $url = Network\Request::buildUrl(['file' => 'bookmarks', 'bookmarkTypeID' => $type, 'version' => Config\Version::BOOKMARKS]);
        return new Xml\User\Bookmarks(Network\Request::fetchUrl($url));
    }
}
