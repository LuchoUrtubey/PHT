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

namespace PHT\Xml\I18n;

use PHT\Xml;

class Translation extends Xml\File
{
    /**
     * Returns language id
     *
     * @return integer
     */
    public function getLanguageId()
    {
        return $this->getXml()->getElementsByTagName('Language')->item(0)->getAttribute('Id');
    }

    /**
     * Returns language name
     *
     * @return string
     */
    public function getLanguageName()
    {
        return $this->getXml()->getElementsByTagName('Language')->item(0)->nodeValue;
    }

    /**
     * Return keeper skill name
     *
     * @return string
     */
    public function getSkillNameKeeper()
    {
        return $this->getSkillName('Keeper');
    }

    /**
     * Return stamina skill name
     *
     * @return string
     */
    public function getSkillNameStamina()
    {
        return $this->getSkillName('Stamina');
    }

    /**
     * Return defender skill name
     *
     * @return string
     */
    public function getSkillNameDefender()
    {
        return $this->getSkillName('Defender');
    }

    /**
     * Return playmaker skill name
     *
     * @return string
     */
    public function getSkillNamePlaymaker()
    {
        return $this->getSkillName('Playmaker');
    }

    /**
     * Return winger skill name
     *
     * @return string
     */
    public function getSkillNameWinger()
    {
        return $this->getSkillName('Winger');
    }

    /**
     * Return scorer skill name
     *
     * @return string
     */
    public function getSkillNameScorer()
    {
        return $this->getSkillName('Scorer');
    }

    /**
     * Return kicker skill name
     *
     * @return string
     */
    public function getSkillNameKicker()
    {
        return $this->getSkillName('Kicker');
    }

    /**
     * Return passer skill name
     *
     * @return string
     */
    public function getSkillNamePasser()
    {
        return $this->getSkillName('Passer');
    }

    /**
     * Return experience skill name
     *
     * @return string
     */
    public function getSkillNameExperience()
    {
        return $this->getSkillName('Experience');
    }

    /**
     * Return leadership skill name
     *
     * @return string
     */
    public function getSkillNameLeaderShip()
    {
        return $this->getSkillName('LeaderShip');
    }

    /**
     * Return form skill name
     *
     * @return string
     */
    public function getSkillNameForm()
    {
        return $this->getSkillName('Form');
    }

    /**
     * Return skill name
     */
    private function getSkillName(string $type): string
    {
        $xpath = new \DOMXPath($this->getXml());
        $nodeList = $xpath->query("//SkillNames/Skill[@Type='" . $type . "']");
        if ($nodeList->length) {
            return trim((string) $nodeList->item(0)->nodeValue);
        }
        return '';
    }

    /**
     * Return skill level
     *
     * @param integer $level
     */
    public function getSkillLevel($level): string
    {
        $xpath = new \DOMXPath($this->getXml());
        $nodeList = $xpath->query("//SkillLevels/Level[@Value='" . $level . "']");
        if ($nodeList->length) {
            return trim((string) $nodeList->item(0)->nodeValue);
        }
        return '';
    }

    /**
     * Return skill sub level
     *
     * @param float $sublevel
     */
    public function getSkillSubLevel($sublevel): string
    {
        $sublevel = str_replace('.', ',', $sublevel);
        $xpath = new \DOMXPath($this->getXml());
        $nodeList = $xpath->query("//SkillSubLevels/SubLevel[@Value='" . $sublevel . "']");
        if ($nodeList->length) {
            return trim((string) $nodeList->item(0)->nodeValue);
        }
        return '';
    }

    /**
     * Returns player specialties label
     */
    public function getPlayerSpecialitiesLabel(): string
    {
        return trim($this->getXml()->getElementsByTagName('PlayerSpecialties')->item(0)->getAttribute('Label'));
    }

    /**
     * Returns player speciality name
     *
     * @param integer $id
     */
    public function getPlayerSpeciality($id): string
    {
        $xpath = new \DOMXPath($this->getXml());
        $nodeList = $xpath->query("//PlayerSpecialties/Item[@Value='" . $id . "']");
        if ($nodeList->length) {
            return trim((string) $nodeList->item(0)->nodeValue);
        }
        return '';
    }

    /**
     * Returns player agreeability label
     */
    public function getPlayerAgreeabilityLabel(): string
    {
        return trim($this->getXml()->getElementsByTagName('PlayerAgreeability')->item(0)->getAttribute('Label'));
    }

    /**
     * Returns player agreeability name
     *
     * @param integer $id
     */
    public function getPlayerAgreeability($id): string
    {
        $xpath = new \DOMXPath($this->getXml());
        $nodeList = $xpath->query("//PlayerAgreeability/Level[@Value='" . $id . "']");
        if ($nodeList->length) {
            return trim((string) $nodeList->item(0)->nodeValue);
        }
        return '';
    }

    /**
     * Returns player agressiveness label
     */
    public function getPlayerAgressivenessLabel(): string
    {
        return trim($this->getXml()->getElementsByTagName('PlayerAgressiveness')->item(0)->getAttribute('Label'));
    }

    /**
     * Returns player agressiveness name
     *
     * @param integer $id
     */
    public function getPlayerAgressiveness($id): string
    {
        $xpath = new \DOMXPath($this->getXml());
        $nodeList = $xpath->query("//PlayerAgressiveness/Level[@Value='" . $id . "']");
        if ($nodeList->length) {
            return trim((string) $nodeList->item(0)->nodeValue);
        }
        return '';
    }

    /**
     * Returns player honesty label
     */
    public function getPlayerHonestyLabel(): string
    {
        return trim($this->getXml()->getElementsByTagName('PlayerHonesty')->item(0)->getAttribute('Label'));
    }

    /**
     * Returns player honesty name
     *
     * @param integer $id
     */
    public function getPlayerHonesty($id): string
    {
        $xpath = new \DOMXPath($this->getXml());
        $nodeList = $xpath->query("//PlayerHonesty/Level[@Value='" . $id . "']");
        if ($nodeList->length) {
            return trim((string) $nodeList->item(0)->nodeValue);
        }
        return '';
    }

    /**
     * Returns tactics type label
     */
    public function getTacticsLabel(): string
    {
        return trim($this->getXml()->getElementsByTagName('TacticTypes')->item(0)->getAttribute('Label'));
    }

    /**
     * Returns tactic name
     *
     * @param integer $id
     */
    public function getTactic($id): string
    {
        $xpath = new \DOMXPath($this->getXml());
        $nodeList = $xpath->query("//TacticTypes/Item[@Value='" . $id . "']");
        if ($nodeList->length) {
            return trim((string) $nodeList->item(0)->nodeValue);
        }
        return '';
    }

    /**
     * Returns match position label
     */
    public function getMatchPositionLabel(): string
    {
        return trim($this->getXml()->getElementsByTagName('MatchPositions')->item(0)->getAttribute('Label'));
    }

    /**
     * Returns match position name
     *
     * @param integer $id
     */
    public function getMatchPositions($id): string
    {
        $xpath = new \DOMXPath($this->getXml());
        $nodeList = $xpath->query("//MatchPositions/Item[@Value='" . $id . "']");
        if ($nodeList->length) {
            return trim((string) $nodeList->item(0)->nodeValue);
        }
        return '';
    }

    /**
     * Returns match position label
     */
    public function getRatingSectorsLabel(): string
    {
        return trim($this->getXml()->getElementsByTagName('RatingSectors')->item(0)->getAttribute('Label'));
    }

    /**
     * Return midfield rating sector name
     *
     * @return string
     */
    public function getRatingSectorsMidfield()
    {
        return $this->getRatingSectors('Midfield');
    }

    /**
     * Return right defense rating sector name
     *
     * @return string
     */
    public function getRatingSectorsRightDefense()
    {
        return $this->getRatingSectors('RightDefense');
    }

    /**
     * Return central defense rating sector name
     *
     * @return string
     */
    public function getRatingSectorsCentralDefense()
    {
        return $this->getRatingSectors('CentralDefense');
    }

    /**
     * Return left defense rating sector name
     *
     * @return string
     */
    public function getRatingSectorsLeftDefense()
    {
        return $this->getRatingSectors('LeftDefense');
    }

    /**
     * Return right attack rating sector name
     *
     * @return string
     */
    public function getRatingSectorsRightAttack()
    {
        return $this->getRatingSectors('RightAttack');
    }

    /**
     * Return central attack rating sector name
     *
     * @return string
     */
    public function getRatingSectorsCentralAttack()
    {
        return $this->getRatingSectors('CentralAttack');
    }

    /**
     * Return left attack rating sector name
     *
     * @return string
     */
    public function getRatingSectorsLeftAttack()
    {
        return $this->getRatingSectors('LeftAttack');
    }

    /**
     * Return indirect set pieces rating sector name
     *
     * @return string
     */
    public function getRatingSectorsIndirectSetPieces()
    {
        return $this->getRatingSectors('Indirect set pieces');
    }

    /**
     * Return defense rating sector name
     *
     * @return string
     */
    public function getRatingSectorsDefense()
    {
        return $this->getRatingSectors('Defense');
    }

    /**
     * Return attack rating sector name
     *
     * @return string
     */
    public function getRatingSectorsAttack()
    {
        return $this->getRatingSectors('Attack');
    }

    /**
     * Returns rating sector name
     */
    private function getRatingSectors(string $type): string
    {
        $xpath = new \DOMXPath($this->getXml());
        $nodeList = $xpath->query("//RatingSectors/Item[@Type='" . $type . "']");
        if ($nodeList->length) {
            return trim((string) $nodeList->item(0)->nodeValue);
        }
        return '';
    }

    /**
     * Returns team attitude label
     */
    public function getTeamAttitudeLabel(): string
    {
        return trim($this->getXml()->getElementsByTagName('TeamAttitude')->item(0)->getAttribute('Label'));
    }

    /**
     * Returns team attitude name
     *
     * @param integer $id
     */
    public function getTeamAttitude($id): string
    {
        $xpath = new \DOMXPath($this->getXml());
        $nodeList = $xpath->query("//TeamAttitude/Level[@Value='" . $id . "']");
        if ($nodeList->length) {
            return trim((string) $nodeList->item(0)->nodeValue);
        }
        return '';
    }

    /**
     * Returns team spirit label
     */
    public function getTeamSpiritLabel(): string
    {
        return trim($this->getXml()->getElementsByTagName('TeamSpirit')->item(0)->getAttribute('Label'));
    }

    /**
     * Returns team spirit name
     *
     * @param integer $id
     */
    public function getTeamSpirit($id): string
    {
        $xpath = new \DOMXPath($this->getXml());
        $nodeList = $xpath->query("//TeamSpirit/Level[@Value='" . $id . "']");
        if ($nodeList->length) {
            return trim((string) $nodeList->item(0)->nodeValue);
        }
        return '';
    }

    /**
     * Returns team confidence label
     */
    public function getTeamConfidenceLabel(): string
    {
        return trim($this->getXml()->getElementsByTagName('Confidence')->item(0)->getAttribute('Label'));
    }

    /**
     * Returns team confidence name
     *
     * @param integer $id
     */
    public function getTeamConfidence($id): string
    {
        $xpath = new \DOMXPath($this->getXml());
        $nodeList = $xpath->query("//Confidence/Level[@Value='" . $id . "']");
        if ($nodeList->length) {
            return trim((string) $nodeList->item(0)->nodeValue);
        }
        return '';
    }

    /**
     * Returns training types label
     */
    public function getTrainingTypesLabel(): string
    {
        return trim($this->getXml()->getElementsByTagName('TrainingTypes')->item(0)->getAttribute('Label'));
    }

    /**
     * Returns training type name
     *
     * @param integer $id
     */
    public function getTrainingType($id): string
    {
        $xpath = new \DOMXPath($this->getXml());
        $nodeList = $xpath->query("//TrainingTypes/Item[@Value='" . $id . "']");
        if ($nodeList->length) {
            return trim((string) $nodeList->item(0)->nodeValue);
        }
        return '';
    }

    /**
     * Returns sponsors label
     */
    public function getSponsorsLabel(): string
    {
        return trim($this->getXml()->getElementsByTagName('Sponsors')->item(0)->getAttribute('Label'));
    }

    /**
     * Returns sponsor name
     *
     * @param integer $id
     */
    public function getSponsor($id): string
    {
        $xpath = new \DOMXPath($this->getXml());
        $nodeList = $xpath->query("//Sponsors/Level[@Value='" . $id . "']");
        if ($nodeList->length) {
            return trim((string) $nodeList->item(0)->nodeValue);
        }
        return '';
    }

    /**
     * Returns fan mood label
     */
    public function getFanMoodLabel(): string
    {
        return trim($this->getXml()->getElementsByTagName('FanMood')->item(0)->getAttribute('Label'));
    }

    /**
     * Returns fan mood name
     *
     * @param integer $id
     */
    public function getFanMood($id): string
    {
        $xpath = new \DOMXPath($this->getXml());
        $nodeList = $xpath->query("//FanMood/Level[@Value='" . $id . "']");
        if ($nodeList->length) {
            return trim((string) $nodeList->item(0)->nodeValue);
        }
        return '';
    }

    /**
     * Returns fan match expectations label
     */
    public function getFanMatchExpectationsLabel(): string
    {
        return trim($this->getXml()->getElementsByTagName('FanMatchExpectations')->item(0)->getAttribute('Label'));
    }

    /**
     * Returns fan match expectation name
     *
     * @param integer $id
     */
    public function getFanMatchExpectation($id): string
    {
        $xpath = new \DOMXPath($this->getXml());
        $nodeList = $xpath->query("//FanMatchExpectations/Level[@Value='" . $id . "']");
        if ($nodeList->length) {
            return trim((string) $nodeList->item(0)->nodeValue);
        }
        return '';
    }

    /**
     * Returns fan season expectations label
     */
    public function getFanSeasonExpectationsLabel(): string
    {
        return trim($this->getXml()->getElementsByTagName('FanSeasonExpectations')->item(0)->getAttribute('Label'));
    }

    /**
     * Returns fan season expectation name
     *
     * @param integer $id
     */
    public function getFanSeasonExpectation($id): string
    {
        $xpath = new \DOMXPath($this->getXml());
        $nodeList = $xpath->query("//FanSeasonExpectations/Level[@Value='" . $id . "']");
        if ($nodeList->length) {
            return trim((string) $nodeList->item(0)->nodeValue);
        }
        return '';
    }

    /**
     * Returns league name
     *
     * @param integer $leagueId
     */
    public function getLeagueName($leagueId): string
    {
        $xpath = new \DOMXPath($this->getXml());
        $nodeList = $xpath->query("//League/LeagueId[.='" . $leagueId . "']");
        if ($nodeList->length) {
            return trim((string) $nodeList->item(0)->parentNode->getElementsByTagName("LanguageLeagueName")->item(0)->nodeValue);
        }
        return '';
    }

    /**
     * Returns league local name
     *
     * @param integer $leagueId
     */
    public function getLeagueLocalName($leagueId): string
    {
        $xpath = new \DOMXPath($this->getXml());
        $nodeList = $xpath->query("//League/LeagueId[.='" . $leagueId . "']");
        if ($nodeList->length) {
            return trim((string) $nodeList->item(0)->parentNode->getElementsByTagName("LocalLeagueName")->item(0)->nodeValue);
        }
        return '';
    }
}
