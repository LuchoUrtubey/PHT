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

namespace PHT\Config;

class Orders
{
    const BEHAVIOUR_NORMAL = 0;
    const BEHAVIOUR_OFFENSIVE = 1;
    const BEHAVIOUR_DEFENSIVE = 2;
    const BEHAVIOUR_TOWARDS_MIDDLE = 3;
    const BEHAVIOUR_TOWARDS_WING = 4;
    const TACTIC_NORMAL = 0;
    const TACTIC_PRESSING = 1;
    const TACTIC_COUNTER_ATTACK = 2;
    const TACTIC_ATTACK_MIDDLE = 3;
    const TACTIC_ATTACK_WINGS = 4;
    const TACTIC_PLAY_CREATIVE = 7;
    const TACTIC_LONG_SHOTS = 8;
    const ATTITUDE_NORMAL = 0;
    const ATTITUDE_PIC = -1;
    const ATTITUDE_MOTS = 1;
    private array $errors = [];
    private $goalkeeper = 0;
    private $rightDefender = 0;
    private $rightDefenderBehaviour = 0;
    private $rightCentralDefender = 0;
    private $rightCentralDefenderBehaviour = 0;
    private $centralDefender = 0;
    private $centralDefenderBehaviour = 0;
    private $leftCentralDefender = 0;
    private $leftCentralDefenderBehaviour = 0;
    private $leftDefender = 0;
    private $leftDefenderBehaviour = 0;
    private $rightWinger = 0;
    private $rightWingerBehaviour = 0;
    private $rightMidfield = 0;
    private $rightMidfieldBehaviour = 0;
    private $centralMidfield = 0;
    private $centralMidfieldBehaviour = 0;
    private $leftMidfield = 0;
    private $leftMidfieldBehaviour = 0;
    private $leftWinger = 0;
    private $leftWingerBehaviour = 0;
    private $rightForward = 0;
    private $rightForwardBehaviour = 0;
    private $centralForward = 0;
    private $centralForwardBehaviour = 0;
    private $leftForward = 0;
    private $leftForwardBehaviour = 0;
    private $substituteGoalkeeper = 0;
    private $substituteDefender = 0;
    private $substituteWingback = 0;
    private $substituteMidfield = 0;
    private $substituteForward = 0;
    private $substituteWinger = 0;
    private int $substituteExtra = 0;
    private $substituteExtraGoalkeeper = 0;
    private $substituteExtraDefender = 0;
    private $substituteExtraWingback = 0;
    private $substituteExtraMidfield = 0;
    private $substituteExtraForward = 0;
    private $substituteExtraWinger = 0;
    private int $substituteExtraExtra = 0;
    private $captain = 0;
    private $setpieces = 0;
    private $penaltyOne = 0;
    private $penaltyTwo = 0;
    private $penaltyThree = 0;
    private $penaltyFour = 0;
    private $penaltyFive = 0;
    private $penaltySix = 0;
    private $penaltySeven = 0;
    private $penaltyEight = 0;
    private $penaltyNine = 0;
    private $penaltyTen = 0;
    private $penaltyEleven = 0;
    private $tactic = 0;
    private $coachModifier = 0;
    private $speechLevel = 0;
    private $substitutions = [];

    /**
     * @param integer $matchId
     * @param string $sourceSystem (use \PHT\Config\Config MATCH_* constants)
     */
    public function __construct(private $matchId, private $sourceSystem)
    {
    }

    /**
     * Return match id
     *
     * @return integer
     */
    public function getMatchId()
    {
        return $this->matchId;
    }

    /**
     * Return if match source system
     *
     * @return string
     */
    public function getSourceSystem()
    {
        return $this->sourceSystem;
    }

    /**
     * Define goalkeeper
     *
     * @param integer $playerId
     */
    public function setGoalkeeper($playerId): void
    {
        $this->goalkeeper = $playerId;
    }

    /**
     * Define right defender and its behaviour
     *
     * @param integer $playerId
     * @param integer $behaviour (use class constants BEHAVIOUR_*)
     */
    public function setRightDefender($playerId, $behaviour = self::BEHAVIOUR_NORMAL): void
    {
        $this->rightDefender = $playerId;
        $this->rightDefenderBehaviour = $behaviour;
    }

    /**
     * Define right central defender and its behaviour
     *
     * @param integer $playerId
     * @param integer $behaviour (use class constants BEHAVIOUR_*)
     */
    public function setRightCentralDefender($playerId, $behaviour = self::BEHAVIOUR_NORMAL): void
    {
        $this->rightCentralDefender = $playerId;
        $this->rightCentralDefenderBehaviour = $behaviour;
    }

    /**
     * Define central defender and its behaviour
     *
     * @param integer $playerId
     * @param integer $behaviour (use class constants BEHAVIOUR_*)
     */
    public function setCentralDefender($playerId, $behaviour = self::BEHAVIOUR_NORMAL): void
    {
        $this->centralDefender = $playerId;
        $this->centralDefenderBehaviour = $behaviour;
    }

    /**
     * Define left central defender and its behaviour
     *
     * @param integer $playerId
     * @param integer $behaviour (use class constants BEHAVIOUR_*)
     */
    public function setLeftCentralDefender($playerId, $behaviour = self::BEHAVIOUR_NORMAL): void
    {
        $this->leftCentralDefender = $playerId;
        $this->leftCentralDefenderBehaviour = $behaviour;
    }

    /**
     * Define left defender and its behaviour
     *
     * @param integer $playerId
     * @param integer $behaviour (use class constants BEHAVIOUR_*)
     */
    public function setLeftDefender($playerId, $behaviour = self::BEHAVIOUR_NORMAL): void
    {
        $this->leftDefender = $playerId;
        $this->leftDefenderBehaviour = $behaviour;
    }

    /**
     * Define right winger and its behaviour
     *
     * @param integer $playerId
     * @param integer $behaviour (use class constants BEHAVIOUR_*)
     */
    public function setRightWinger($playerId, $behaviour = self::BEHAVIOUR_NORMAL): void
    {
        $this->rightWinger = $playerId;
        $this->rightWingerBehaviour = $behaviour;
    }

    /**
     * Define right midfield and its behaviour
     *
     * @param integer $playerId
     * @param integer $behaviour (use class constants BEHAVIOUR_*)
     */
    public function setRightMidfield($playerId, $behaviour = self::BEHAVIOUR_NORMAL): void
    {
        $this->rightMidfield = $playerId;
        $this->rightMidfieldBehaviour = $behaviour;
    }

    /**
     * Define central midfield and its behaviour
     *
     * @param integer $playerId
     * @param integer $behaviour (use class constants BEHAVIOUR_*)
     */
    public function setCentralMidfield($playerId, $behaviour = self::BEHAVIOUR_NORMAL): void
    {
        $this->centralMidfield = $playerId;
        $this->centralMidfieldBehaviour = $behaviour;
    }

    /**
     * Define left midfield and its behaviour
     *
     * @param integer $playerId
     * @param integer $behaviour (use class constants BEHAVIOUR_*)
     */
    public function setLeftMidfield($playerId, $behaviour = self::BEHAVIOUR_NORMAL): void
    {
        $this->leftMidfield = $playerId;
        $this->leftMidfieldBehaviour = $behaviour;
    }

    /**
     * Define left winger and its behaviour
     *
     * @param integer $playerId
     * @param integer $behaviour (use class constants BEHAVIOUR_*)
     */
    public function setLeftWinger($playerId, $behaviour = self::BEHAVIOUR_NORMAL): void
    {
        $this->leftWinger = $playerId;
        $this->leftWingerBehaviour = $behaviour;
    }

    /**
     * Define right forward and its behaviour
     *
     * @param integer $playerId
     * @param integer $behaviour (use class constants BEHAVIOUR_*)
     */
    public function setRightForward($playerId, $behaviour = self::BEHAVIOUR_NORMAL): void
    {
        $this->rightForward = $playerId;
        $this->rightForwardBehaviour = $behaviour;
    }

    /**
     * Define central forward and its behaviour
     *
     * @param integer $playerId
     * @param integer $behaviour (use class constants BEHAVIOUR_*)
     */
    public function setCentralForward($playerId, $behaviour = self::BEHAVIOUR_NORMAL): void
    {
        $this->centralForward = $playerId;
        $this->centralForwardBehaviour = $behaviour;
    }

    /**
     * Define left forward and its behaviour
     *
     * @param integer $playerId
     * @param integer $behaviour (use class constants BEHAVIOUR_*)
     */
    public function setLeftForward($playerId, $behaviour = self::BEHAVIOUR_NORMAL): void
    {
        $this->leftForward = $playerId;
        $this->leftForwardBehaviour = $behaviour;
    }

    /**
     * Define goalkeeper substitute
     *
     * @param integer $playerId
     */
    public function setSubstituteGoalkeeper($playerId): void
    {
        $this->substituteGoalkeeper = $playerId;
    }

    /**
     * Define extra goalkeeper substitute
     *
     * @param integer $playerId
     */
    public function setSubstituteExtraGoalkeeper($playerId): void
    {
        $this->substituteExtraGoalkeeper = $playerId;
    }

    /**
     * Define defender substitute
     *
     * @param integer $playerId
     */
    public function setSubstituteDefender($playerId): void
    {
        $this->substituteDefender = $playerId;
    }

    /**
     * Define extra defender substitute
     *
     * @param integer $playerId
     */
    public function setSubstituteExtraDefender($playerId): void
    {
        $this->substituteExtraDefender = $playerId;
    }

    /**
     * Define wing back substitute
     *
     * @param integer $playerId
     */
    public function setSubstituteWingback($playerId): void
    {
        $this->substituteWingback = $playerId;
    }

    /**
     * Define extra wing back substitute
     *
     * @param integer $playerId
     */
    public function setSubstituteExtraWingback($playerId): void
    {
        $this->substituteExtraWingback = $playerId;
    }

    /**
     * Define midfield substitute
     *
     * @param integer $playerId
     */
    public function setSubstituteMidfield($playerId): void
    {
        $this->substituteMidfield = $playerId;
    }

    /**
     * Define extra midfield substitute
     *
     * @param integer $playerId
     */
    public function setSubstituteExtraMidfield($playerId): void
    {
        $this->substituteExtraMidfield = $playerId;
    }

    /**
     * Define winger substitute
     *
     * @param integer $playerId
     */
    public function setSubstituteWinger($playerId): void
    {
        $this->substituteWinger = $playerId;
    }

    /**
     * Define extra winger substitute
     *
     * @param integer $playerId
     */
    public function setSubstituteExtraWinger($playerId): void
    {
        $this->substituteExtraWinger = $playerId;
    }

    /**
     * Define forward substitute
     *
     * @param integer $playerId
     */
    public function setSubstituteForward($playerId): void
    {
        $this->substituteForward = $playerId;
    }

    /**
     * Define extra forward substitute
     *
     * @param integer $playerId
     */
    public function setSubstituteExtraForward($playerId): void
    {
        $this->substituteExtraForward = $playerId;
    }

    /**
     * Define captain
     *
     * @param integer $playerId
     */
    public function setCaptain($playerId): void
    {
        $this->captain = $playerId;
    }

    /**
     * Define set pieces taker
     *
     * @param integer $playerId
     */
    public function setSetpieces($playerId): void
    {
        $this->setpieces = $playerId;
    }

    /**
     * Define penalty taker number 1
     *
     * @param integer $playerId
     */
    public function setPenalty1($playerId): void
    {
        $this->penaltyOne = $playerId;
    }

    /**
     * Define penalty taker number 2
     *
     * @param integer $playerId
     */
    public function setPenalty2($playerId): void
    {
        $this->penaltyTwo = $playerId;
    }

    /**
     * Define penalty taker number 3
     *
     * @param integer $playerId
     */
    public function setPenalty3($playerId): void
    {
        $this->penaltyThree = $playerId;
    }

    /**
     * Define penalty taker number 4
     *
     * @param integer $playerId
     */
    public function setPenalty4($playerId): void
    {
        $this->penaltyFour = $playerId;
    }

    /**
     * Define penalty taker number 5
     *
     * @param integer $playerId
     */
    public function setPenalty5($playerId): void
    {
        $this->penaltyFive = $playerId;
    }

    /**
     * Define penalty taker number 6
     *
     * @param integer $playerId
     */
    public function setPenalty6($playerId): void
    {
        $this->penaltySix = $playerId;
    }

    /**
     * Define penalty taker number 7
     *
     * @param integer $playerId
     */
    public function setPenalty7($playerId): void
    {
        $this->penaltySeven = $playerId;
    }

    /**
     * Define penalty taker number 8
     *
     * @param integer $playerId
     */
    public function setPenalty8($playerId): void
    {
        $this->penaltyEight = $playerId;
    }

    /**
     * Define penalty taker number 9
     *
     * @param integer $playerId
     */
    public function setPenalty9($playerId): void
    {
        $this->penaltyNine = $playerId;
    }

    /**
     * Define penalty taker number 10
     *
     * @param integer $playerId
     */
    public function setPenalty10($playerId): void
    {
        $this->penaltyTen = $playerId;
    }

    /**
     * Define penalty taker number 11
     *
     * @param integer $playerId
     */
    public function setPenalty11($playerId): void
    {
        $this->penaltyEleven = $playerId;
    }

    /**
     * Define match tactic
     *
     * @param integer $code (use class constant TACTIC_*)
     */
    public function setTactic($code): void
    {
        $this->tactic = $code;
    }

    /**
     * Define coach modifier
     *
     * @param integer $level (from -10 to +10)
     */
    public function setCoachModifier($level): void
    {
        $this->coachModifier = $level;
    }

    /**
     * Define match attitude
     *
     * @param integer $code (use class constant ATTITUDE_*)
     */
    public function setAttitude($code): void
    {
        $this->speechLevel = $code;
    }

    /**
     * Add a substitution
     *
     * @param \PHT\Config\OrdersSubstitution $substitution
     */
    public function addSubstitution($substitution): void
    {
        $this->substitutions[] = $substitution;
    }

    /**
     * Return if lineup has error
     */
    public function hasError(): bool
    {
        $this->errors = [];
        $team = [];
        $num = $def = $mid = $for = 0;
        $lineups = ['5-5-0', '5-4-1', '5-3-2', '5-2-3', '4-5-1', '4-4-2', '4-3-3', '3-5-2', '3-4-3', '2-5-3'];
        if ($this->goalkeeper != 0) {
            ++$num;
            $team[] = $this->goalkeeper;
        }
        if ($this->rightDefender != 0) {
            ++$num;
            ++$def;
            $team[] = $this->rightDefender;
        }
        if ($this->rightCentralDefender != 0) {
            ++$num;
            ++$def;
            $team[] = $this->rightCentralDefender;
        }
        if ($this->centralDefender != 0) {
            ++$num;
            ++$def;
            $team[] = $this->centralDefender;
        }
        if ($this->leftCentralDefender != 0) {
            ++$num;
            ++$def;
            $team[] = $this->leftCentralDefender;
        }
        if ($this->leftDefender != 0) {
            ++$num;
            ++$def;
            $team[] = $this->leftDefender;
        }
        if ($this->rightWinger != 0) {
            ++$num;
            ++$mid;
            $team[] = $this->rightWinger;
        }
        if ($this->rightMidfield != 0) {
            ++$num;
            ++$mid;
            $team[] = $this->rightMidfield;
        }
        if ($this->centralMidfield != 0) {
            ++$num;
            ++$mid;
            $team[] = $this->centralMidfield;
        }
        if ($this->leftMidfield != 0) {
            ++$num;
            ++$mid;
            $team[] = $this->leftMidfield;
        }
        if ($this->leftWinger != 0) {
            ++$num;
            ++$mid;
            $team[] = $this->leftWinger;
        }
        if ($this->rightForward != 0) {
            ++$num;
            ++$for;
            $team[] = $this->rightForward;
        }
        if ($this->centralForward != 0) {
            ++$num;
            ++$for;
            $team[] = $this->centralForward;
        }
        if ($this->leftForward != 0) {
            ++$num;
            ++$for;
            $team[] = $this->leftForward;
        }
        if ($num < 9) {
            $this->errors[] = "Less than 9 players";
        }
        if ($num > 11) {
            $this->errors[] = "More than 11 players";
        }
        if ($this->goalkeeper == 0) {
            $this->errors[] = "No goalkeeper";
        }
        if (!in_array($def . '-' . $mid . '-' . $for, $lineups)) {
            $this->errors[] = "Invalid formation: " . $def . '-' . $mid . '-' . $for;
        }
        if ($this->coachModifier < -10 || $this->coachModifier > 10) {
            $this->errors[] = "Invalid coach modifier: " . $this->coachModifier . ". Value must be between -10 and 10";
        }
        if (count($team) != count(array_unique($team))) {
            $count = array_filter(array_count_values($team), fn(int $e): bool => $e > 1);
            foreach ($count as $id => $use) {
                $this->errors[] = "Player " . $id . " used " . $use . " times";
            }
        }
        $bench = [$this->substituteGoalkeeper, $this->substituteDefender, $this->substituteWingback, $this->substituteMidfield, $this->substituteForward, $this->substituteWinger, $this->substituteExtra];
        foreach ($this->substitutions as $i => $sub) {
            $sub = $this->{'substitution' . $i};
            if (!$sub instanceof OrdersSubstitution) {
                $this->errors[] = "Invalid substitution $i";
            } elseif ($sub->orderType == $sub::TYPE_SUBSTITUTION) {
                if ($sub->playerIn && !in_array($sub->playerIn, $bench)) {
                    $this->errors[] = "Substitution $i set a player which is not substitute : " . $sub->playerIn;
                }
            }
        }
        foreach ([$this->substituteExtraGoalkeeper, $this->substituteExtraDefender, $this->substituteExtraWingback, $this->substituteExtraMidfield, $this->substituteExtraForward, $this->substituteExtraWinger, $this->substituteExtraExtra] as $extra) {
            if ($extra !== 0 && !in_array($extra, $bench)) {
                $this->errors[] = "Extra substitute player $extra is not on the substitute bench";
            }
        }
        return $this->getErrorNumber() > 0;
    }

    /**
     * Return error number
     */
    public function getErrorNumber(): int
    {
        return count($this->errors);
    }

    /**
     * Return error
     *
     * @param integer $index
     * @return string
     */
    public function getError($index)
    {
        $index = round($index);
        if ($index > Config::$forIndex && $index < $this->getErrorNumber() + Config::$forIndex) {
            $index -= Config::$forIndex;
            return $this->errors[$index];
        }
        return null;
    }

    /**
     * Return errors
     *
     * @return string[]
     */
    public function getErrors()
    {
        return $this->errors;
    }

    /**
     * Return lineup as json string
     *
     * @return string
     */
    public function getJson(): string|false
    {
        $json = [];
        $json["positions"] = [
            ["id" => $this->goalkeeper, "behaviour" => 0],
            ["id" => $this->rightDefender, "behaviour" => $this->rightDefenderBehaviour],
            ["id" => $this->rightCentralDefender, "behaviour" => $this->rightCentralDefenderBehaviour],
            ["id" => $this->centralDefender, "behaviour" => $this->centralDefenderBehaviour],
            ["id" => $this->leftCentralDefender, "behaviour" => $this->leftCentralDefenderBehaviour],
            ["id" => $this->leftDefender, "behaviour" => $this->leftDefenderBehaviour],
            ["id" => $this->rightWinger, "behaviour" => $this->rightWingerBehaviour],
            ["id" => $this->rightMidfield, "behaviour" => $this->rightMidfieldBehaviour],
            ["id" => $this->centralMidfield, "behaviour" => $this->centralMidfieldBehaviour],
            ["id" => $this->leftMidfield, "behaviour" => $this->leftMidfieldBehaviour],
            ["id" => $this->leftWinger, "behaviour" => $this->leftWingerBehaviour],
            ["id" => $this->rightForward, "behaviour" => $this->rightForwardBehaviour],
            ["id" => $this->centralForward, "behaviour" => $this->centralForwardBehaviour],
            ["id" => $this->leftForward, "behaviour" => $this->leftForwardBehaviour]
        ];
        $json['bench'] = [
            ["id" => $this->substituteGoalkeeper, "behaviour" => 0],
            ["id" => $this->substituteDefender, "behaviour" => 0],
            ["id" => $this->substituteWingback, "behaviour" => 0],
            ["id" => $this->substituteMidfield, "behaviour" => 0],
            ["id" => $this->substituteForward, "behaviour" => 0],
            ["id" => $this->substituteWinger, "behaviour" => 0],
            ["id" => $this->substituteExtra, "behaviour" => 0],
            ["id" => $this->substituteExtraGoalkeeper, "behaviour" => 0],
            ["id" => $this->substituteExtraDefender, "behaviour" => 0],
            ["id" => $this->substituteExtraWingback, "behaviour" => 0],
            ["id" => $this->substituteExtraMidfield, "behaviour" => 0],
            ["id" => $this->substituteExtraForward, "behaviour" => 0],
            ["id" => $this->substituteExtraWinger, "behaviour" => 0],
            ["id" => $this->substituteExtraExtra, "behaviour" => 0]
        ];
        $json['kickers'] = [
            ["id" => $this->penaltyOne, "behaviour" => 0],
            ["id" => $this->penaltyTwo, "behaviour" => 0],
            ["id" => $this->penaltyThree, "behaviour" => 0],
            ["id" => $this->penaltyFour, "behaviour" => 0],
            ["id" => $this->penaltyFive, "behaviour" => 0],
            ["id" => $this->penaltySix, "behaviour" => 0],
            ["id" => $this->penaltySeven, "behaviour" => 0],
            ["id" => $this->penaltyEight, "behaviour" => 0],
            ["id" => $this->penaltyNine, "behaviour" => 0],
            ["id" => $this->penaltyTen, "behaviour" => 0],
            ["id" => $this->penaltyEleven, "behaviour" => 0]
        ];
        $json['captain'] = $this->captain;
        $json['setPieces'] = $this->setpieces;
        $json["settings"] = [
            "tactic" => $this->tactic,
            "coachModifier" => $this->coachModifier,
            "speechLevel" => $this->speechLevel,
            "newLineup" => ""
        ];
        $json["substitutions"] = [];
        foreach ($this->substitutions as $sub) {
            if (!$sub instanceof OrdersSubstitution) {
                continue;
            }
            $json["substitutions"][] = [
                "playerin" => $sub->playerIn,
                "playerout" => $sub->playerInOut,
                "orderType" => $sub->orderType,
                "min" => $sub->minute,
                "pos" => $sub->position,
                "beh" => $sub->behaviour,
                "card" => $sub->card,
                "standing" => $sub->standing
            ];
        }
        return json_encode($json);
    }
}
