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

namespace PHT\Wrapper\Team;

use PHT\Xml;
use PHT\Config;
use PHT\Network;
use PHT\Utils;
use PHT\Exception;

class Senior
{
    /**
     * @param integer $id
     * @param integer $userId
     */
    public static function team($id = null, $userId = null): \PHT\Xml\Team\Senior
    {
        $params = ['file' => 'teamdetails', 'version' => Config\Version::TEAMDETAILS];
        if ($id !== null) {
            $params['teamID'] = $id;
        }
        if ($userId !== null) {
            $params['userID'] = $userId;
        }
        $url = Network\Request::buildUrl($params);
        return new Xml\Team\Senior(Network\Request::fetchUrl($url), $id);
    }

    /**
     * @param integer $countryCurrency (Constant taken from \PHT\Utils\Money class)
     * @param integer $teamId
     */
    public static function economy($countryCurrency = null, $teamId = null): \PHT\Xml\Team\Economy
    {
        $url = Network\Request::buildUrl(['file' => 'economy', 'version' => Config\Version::ECONOMY, 'teamId' => $teamId]);
        return new Xml\Team\Economy(Network\Request::fetchUrl($url), $countryCurrency);
    }

    /**
     * @param integer $arenaId
     * @param integer $teamId
     */
    public static function arena($arenaId = null, $teamId = null): \PHT\Xml\Team\Arena
    {
        $params = ['file' => 'arenadetails', 'version' => Config\Version::ARENADETAILS];
        if ($arenaId !== null) {
            $params['arenaID'] = $arenaId;
        } elseif ($teamId !== null) {
            $params['teamID'] = $teamId;
        }
        $url = Network\Request::buildUrl($params);
        return new Xml\Team\Arena(Network\Request::fetchUrl($url));
    }

    /**
     * @param integer $teamId
     * @param boolean $includeMatchInfo
     */
    public static function players($teamId = null, $includeMatchInfo = true): \PHT\Xml\Team\Senior\Players
    {
        $params = ['file' => 'players', 'version' => Config\Version::PLAYERS, 'actionType' => 'view'];
        if ($teamId !== null) {
            $params['teamID'] = $teamId;
        }
        if ($includeMatchInfo == true) {
            $params['includeMatchInfo'] = 'true';
        }
        $url = Network\Request::buildUrl($params);
        return new Xml\Team\Senior\Players(Network\Request::fetchUrl($url));
    }

    /**
     * @param integer $teamId
     * @param boolean $includeMatchInfo
     */
    public static function grownplayers($teamId = null, $includeMatchInfo = true): \PHT\Xml\Team\Senior\Players
    {
        $params = ['file' => 'players', 'version' => Config\Version::PLAYERS, 'actionType' => 'viewOldies'];
        if ($teamId !== null) {
            $params['teamID'] = $teamId;
        }
        if ($includeMatchInfo == true) {
            $params['includeMatchInfo'] = 'true';
        }
        $url = Network\Request::buildUrl($params);
        return new Xml\Team\Senior\Players(Network\Request::fetchUrl($url));
    }

    /**
     * @param integer $teamId
     * @param boolean $includeMatchInfo
     */
    public static function trainedcoaches($teamId = null, $includeMatchInfo = true): \PHT\Xml\Team\Senior\Players
    {
        $params = ['file' => 'players', 'version' => Config\Version::PLAYERS, 'actionType' => 'viewOldCoaches'];
        if ($teamId !== null) {
            $params['teamID'] = $teamId;
        }
        if ($includeMatchInfo == true) {
            $params['includeMatchInfo'] = 'true';
        }
        $url = Network\Request::buildUrl($params);
        return new Xml\Team\Senior\Players(Network\Request::fetchUrl($url));
    }

    /**
     * @param integer $teamId
     */
    public static function training($teamId = null): \PHT\Xml\Team\Senior\Training
    {
        $params = ['file' => 'training', 'version' => Config\Version::TRAINING];
        if ($teamId !== null) {
            $params['teamId'] = $teamId;
        }
        $url = Network\Request::buildUrl($params);
        return new Xml\Team\Senior\Training(Network\Request::fetchUrl($url));
    }

    /**
     * @param integer $teamId
     * @param integer $type
     * @param integer $intensity
     * @param integer $stamina
     * @return boolean
     */
    public static function train($teamId, $type = null, $intensity = null, $stamina = null)
    {
        if ($type === null && $intensity === null && $stamina === null) {
            return false;
        }
        $params = ['file' => 'training', 'actionType' => 'setTraining', 'version' => Config\Version::TRAINING, 'teamId' => $teamId];
        if ($type !== null) {
            $params['trainingType'] = $type;
        }
        if ($intensity !== null) {
            $params['trainingLevel'] = $intensity;
        }
        if ($stamina !== null) {
            $params['trainingLevelStamina'] = $stamina;
        }
        $url = Network\Request::buildUrl($params);
        $xml = new Xml\File(Network\Request::fetchUrl($url));
        return strtolower((string) $xml->getXml()->getElementsByTagName('TrainingSet')->item(0)->nodeValue) == 'true';
    }

    /**
     * @param integer $teamId
     * @param string $showBeforeDate (format should be : yyyy-mm-dd  - If not specified : returned matches are from now minus 28 days to now plus 28 days)
     * @throws \PHT\Exception\InvalidArgumentException
     */
    public static function matches($teamId = null, $showBeforeDate = null): \PHT\Xml\Team\Match\Listing
    {
        if ($showBeforeDate !== null && !preg_match('/^[0-9]{4}-[0-9]{2}-[0-9]{2}$/', $showBeforeDate)) {
            throw new Exception\InvalidArgumentException('Parameter $showBeforeDate must have format yyyy-mm-dd');
        }
        $params = ['file' => 'matches', 'version' => Config\Version::MATCHES];
        if ($showBeforeDate !== null) {
            $params['lastMatchDate'] = $showBeforeDate;
        }
        if ($teamId !== null) {
            $params['teamID'] = $teamId;
        }
        $url = Network\Request::buildUrl($params);
        return new Xml\Team\Match\Listing(Network\Request::fetchUrl($url));
    }

    /**
     * @param integer $teamId
     * @param string $startDate
     * @param string $endDate
     * @param integer $season
     * @throws \PHT\Exception\InvalidArgumentException
     */
    public static function archives($teamId = null, $startDate = null, $endDate = null, $season = null): \PHT\Xml\Team\Match\Archive
    {
        if ($startDate !== null && !preg_match('/^[0-9]{4}-[0-9]{2}-[0-9]{2}$/', $startDate)) {
            throw new Exception\InvalidArgumentException('Parameter $startDate must have format yyyy-mm-dd');
        }
        if ($endDate !== null && !preg_match('/^[0-9]{4}-[0-9]{2}-[0-9]{2}$/', $endDate)) {
            throw new Exception\InvalidArgumentException('Parameter $endDate must have format yyyy-mm-dd');
        }

        Utils\Date::analyse($startDate, $endDate);

        $params = ['file' => 'matchesarchive', 'isYouth' => 'false', 'version' => Config\Version::MATCHESARCHIVE];
        if ($teamId !== null) {
            $params['teamID'] = $teamId;
        }
        $params['firstMatchDate'] = $startDate;
        $params['lastMatchDate'] = $endDate;
        if ($season !== null) {
            $params['season'] = $season;
        }
        $url = Network\Request::buildUrl($params);
        return new Xml\Team\Match\Archive(Network\Request::fetchUrl($url));
    }

    /**
     * @param integer $teamId
     */
    public static function hofplayers($teamId = null): \PHT\Xml\Team\Senior\Hof
    {
        $params = ['file' => 'hofplayers', 'version' => Config\Version::HOFPLAYERS];
        if ($teamId !== null) {
            $params['teamId'] = $teamId;
        }
        $url = Network\Request::buildUrl($params);
        return new Xml\Team\Senior\Hof(Network\Request::fetchUrl($url), $teamId);
    }

    /**
     * @param integer $teamId
     */
    public static function avatars($teamId = null): \PHT\Xml\Team\Avatars
    {
        $params = ['file' => 'avatars', 'version' => Config\Version::AVATARS];
        if ($teamId !== null) {
            $params['teamId'] = $teamId;
        }
        $url = Network\Request::buildUrl($params);
        return new Xml\Team\Avatars(Network\Request::fetchUrl($url), Config\Config::SENIOR, $teamId);
    }

    /**
     * @param integer $teamId
     */
    public static function hofavatars($teamId = null): \PHT\Xml\Team\Avatars
    {
        $params = ['file' => 'avatars', 'actionType' => 'hof', 'version' => Config\Version::AVATARS];
        if ($teamId !== null) {
            $params['teamId'] = $teamId;
        }
        $url = Network\Request::buildUrl($params);
        return new Xml\Team\Avatars(Network\Request::fetchUrl($url), Config\Config::HOF, $teamId);
    }

    /**
     * @param integer $teamId
     */
    public static function staffavatars($teamId = null): \PHT\Xml\Team\Avatars
    {
        $params = ['file' => 'staffavatars', 'version' => Config\Version::STAFFAVATARS];
        if ($teamId !== null) {
            $params['teamId'] = $teamId;
        }
        $url = Network\Request::buildUrl($params);
        return new Xml\Team\Avatars(Network\Request::fetchUrl($url), Config\Config::STAFF, $teamId);
    }

    /**
     * @param integer $teamId
     * @return \PHT\Xml\Team\Staff\TrainerAvatar
     */
    public static function traineravatar($teamId = null)
    {
        $params = ['file' => 'staffavatars', 'version' => Config\Version::STAFFAVATARS];
        if ($teamId !== null) {
            $params['teamId'] = $teamId;
        }
        $url = Network\Request::buildUrl($params);
        $staff = new Xml\Team\Avatars(Network\Request::fetchUrl($url), Config\Config::TRAINER, $teamId);
        return $staff->getTrainerAvatar();
    }

    /**
     * @param integer $teamId
     * @param integer $page
     */
    public static function transfershistory($teamId = null, $page = 1): \PHT\Xml\Team\Transfer\History
    {
        $params = ['file' => 'transfersteam', 'pageIndex' => $page, 'version' => Config\Version::TRANSFERSTEAM];
        if ($teamId !== null) {
            $params['teamID'] = $teamId;
        }
        $url = Network\Request::buildUrl($params);
        return new Xml\Team\Transfer\History(Network\Request::fetchUrl($url));
    }

    /**
     * @param integer $teamId
     * @param integer $onlyType
     */
    public static function bids($teamId = null, $onlyType = null): \PHT\Xml\Team\Transfer\Bids
    {
        $params = ['file' => 'currentbids', 'version' => Config\Version::CURRENTBIDS, 'actionType' => 'view'];
        if ($teamId !== null) {
            $params['teamID'] = $teamId;
        }
        $url = Network\Request::buildUrl($params);
        return new Xml\Team\Transfer\Bids(Network\Request::fetchUrl($url), $onlyType);
    }

    /**
     * @param integer $teamId
     */
    public static function deletetransfers($teamId = null): void
    {
        $params = ['file' => 'currentbids', 'version' => Config\Version::CURRENTBIDS, 'actionType' => 'deleteAllFinished'];
        if ($teamId !== null) {
            $params['teamId'] = $teamId;
        }
        $url = Network\Request::buildUrl($params);
        Network\Request::fetchUrl($url);
    }

    /**
     * @param integer $teamId
     */
    public static function fans($teamId = null): \PHT\Xml\Team\Fans
    {
        $params = ['file' => 'fans', 'version' => Config\Version::FANS];
        if ($teamId !== null) {
            $params['teamId'] = $teamId;
        }
        $url = Network\Request::buildUrl($params);
        return new Xml\Team\Fans(Network\Request::fetchUrl($url));
    }

    /**
     * @param integer $teamId
     */
    public static function staff($teamId = null): \PHT\Xml\Team\Staff
    {
        $params = ['file' => 'stafflist', 'version' => Config\Version::STAFFLIST];
        if ($teamId !== null) {
            $params['teamId'] = $teamId;
        }
        $url = Network\Request::buildUrl($params);
        return new Xml\Team\Staff(Network\Request::fetchUrl($url), $teamId);
    }

    /**
     * @param integer $teamId
     * @param integer $userId
     */
    public static function flags($teamId = null, $userId = null): \PHT\Xml\Team\Flags
    {
        $params = ['file' => 'teamdetails', 'version' => Config\Version::TEAMDETAILS, 'includeFlags' => 'true', 'includeDomesticFlags' => 'true'];
        if ($teamId !== null) {
            $params['teamID'] = $teamId;
        }
        if ($userId !== null) {
            $params['userID'] = $teamId;
        }
        $url = Network\Request::buildUrl($params);
        return new Xml\Team\Flags(Network\Request::fetchUrl($url), $teamId);
    }

    /**
     * @param integer $teamId
     * @param boolean $weekendFriendly
     */
    public static function challenges($teamId = null, $weekendFriendly = false): \PHT\Xml\Team\Challenges
    {
        $params = ['file' => 'challenges', 'version' => Config\Version::CHALLENGES, 'isWeekendFriendly' => (int)$weekendFriendly];
        if ($teamId !== null) {
            $params['teamId'] = $teamId;
        }
        $url = Network\Request::buildUrl($params);
        return new Xml\Team\Challenges(Network\Request::fetchUrl($url));
    }

    /**
     * @param integer $oppenentTeamId
     * @param integer $matchType (see \PHT\Config\Config CHALLENGE_* constants)
     * @param integer $matchPlace (see \PHT\Config\Config CHALLENGE_* constants)
     * @param integer $arenaId (only for neutral arena)
     * @param integer $teamId
     * @param boolean $weekendFriendly
     */
    public static function challenge($oppenentTeamId, $matchType, $matchPlace, $arenaId = null, $teamId = null, $weekendFriendly = false): void
    {
        $params = ['file' => 'challenges', 'version' => Config\Version::CHALLENGES, 'actionType' => 'challenge', 'opponentTeamId' => $oppenentTeamId, 'matchType' => $matchType, 'matchPlace' => $matchPlace, 'isWeekendFriendly' => (int)$weekendFriendly];
        if ($teamId !== null) {
            $params['teamId'] = $teamId;
        }
        if ($arenaId !== null) {
            $params['neutralArenaId'] = $arenaId;
        }
        $url = Network\Request::buildUrl($params);
        Network\Request::fetchUrl($url);
    }

}
