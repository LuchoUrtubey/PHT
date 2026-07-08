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

use PHT\Utils;

class TransferMarket
{
    const SKILL_GOALKEEPER = 1;
    const SKILL_STAMINA = 2;
    const SKILL_SETPIECES = 3;
    const SKILL_DEFENDING = 4;
    const SKILL_SCORING = 5;
    const SKILL_WINGER = 6;
    const SKILL_PASSING = 7;
    const SKILL_PLAYMAKING = 8;
    const SKILL_TRAINER = 9;
    const SKILL_LEADERSHIP = 10;
    const SKILL_EXPERIENCE = 11;

    private $ageMin;
    private $dayMin;
    private $ageMax;
    private $dayMax;
    private $skillType1;
    private $skillMin1;
    private $skillMax1;
    private $skillType2;
    private $skillMin2;
    private $skillMax2;
    private $skillType3;
    private $skillMin3;
    private $skillMax3;
    private $skillType4;
    private $skillMin4;
    private $skillMax4;
    private $specialty;
    private $country;
    private $tsiMin;
    private $tsiMax;
    private $priceMin;
    private $priceMax;
    private $pageSize;
    private $pageIndex;

    /**
     * Set min age (Can also set min days with float age parameter)
     *
     * @param float $age
     */
    public function setMinAge($age): void
    {
        if (round($age) != $age) {
            [$this->ageMin, $this->dayMin] = explode('.', (string)$age);
        } else {
            $this->ageMin = $age;
        }
    }

    /**
     * Set max age (Can also set max days with float age parameter)
     *
     * @param float $age
     */
    public function setMaxAge($age): void
    {
        if (round($age) != $age) {
            [$this->ageMax, $this->dayMax] = explode('.', (string)$age);
        } else {
            $this->ageMax = $age;
        }
    }

    /**
     * Set min days
     *
     * @param integer $days
     */
    public function setMinDays($days): void
    {
        $this->dayMin = $days;
    }

    /**
     * Set max days
     *
     * @param integer $days
     */
    public function setMaxDays($days): void
    {
        $this->dayMax = $days;
    }

    /**
     * Set first skill search
     *
     * @param integer $type
     * @param integer $min
     * @param integer $max
     */
    public function setFirstSkill($type, $min = null, $max = null): void
    {
        $this->setSkill(1, $type, $min, $max);
    }

    /**
     * Set second skill search
     *
     * @param integer $type
     * @param integer $min
     * @param integer $max
     */
    public function setSecondSkill($type, $min = null, $max = null): void
    {
        $this->setSkill(2, $type, $min, $max);
    }

    /**
     * Set third skill search
     *
     * @param integer $type
     * @param integer $min
     * @param integer $max
     */
    public function setThirdSkill($type, $min = null, $max = null): void
    {
        $this->setSkill(3, $type, $min, $max);
    }

    /**
     * Set fourth skill search
     *
     * @param integer $type
     * @param integer $min
     * @param integer $max
     */
    public function setFourthSkill($type, $min = null, $max = null): void
    {
        $this->setSkill(4, $type, $min, $max);
    }

    /**
     * @param integer $type
     * @param integer $min
     * @param integer $max
     */
    private function setSkill(int $num, $type, $min, $max): void
    {
        $this->{'skillType' . $num} = $type;
        if ($min !== null) {
            $this->{'skillMin' . $num} = $min;
        }
        if ($max !== null) {
            $this->{'skillMax' . $num} = $max;
        }
    }

    /**
     * Set specialty
     *
     * @param integer $specialtyId
     */
    public function setSpecialty($specialtyId): void
    {
        $this->specialty = $specialtyId;
    }

    /**
     * Set native country
     *
     * @param integer $countryId
     */
    public function setCountryId($countryId): void
    {
        $this->country = $countryId;
    }

    /**
     * Set min TSI
     *
     * @param integer $tsi
     */
    public function setMinTSI($tsi): void
    {
        $this->tsiMin = $tsi;
    }

    /**
     * Set max TSI
     *
     * @param integer $tsi
     */
    public function setMaxTSI($tsi): void
    {
        $this->tsiMax = $tsi;
    }

    /**
     * Set min price
     *
     * @param integer $price
     * @param integer $countryCurrency (Constant taken from \PHT\Utils\Money class)
     */
    public function setMinPrice($price, $countryCurrency = Utils\Money::SVERIGE): void
    {
        $this->priceMin = Utils\Money::toSEK($price, $countryCurrency);
    }

    /**
     * Set max price
     *
     * @param integer $price
     * @param integer $countryCurrency (Constant taken from \PHT\Utils\Money class)
     */
    public function setMaxPrice($price, $countryCurrency = Utils\Money::SVERIGE): void
    {
        $this->priceMax = Utils\Money::toSEK($price, $countryCurrency);
    }

    /**
     * Set result page size
     *
     * @param integer $size
     */
    public function setSize($size): void
    {
        $this->pageSize = $size;
    }

    /**
     * Set result page index
     *
     * @param integer $page
     */
    public function setPage($page): void
    {
        $this->pageIndex = $page;
    }

    /**
     * Returns min age
     *
     * @return integer
     */
    public function getMinAge()
    {
        return $this->ageMin;
    }

    /**
     * Returns max age
     *
     * @return integer
     */
    public function getMaxAge()
    {
        return $this->ageMax;
    }

    /**
     * Returns min days
     *
     * @return integer
     */
    public function getMinDays()
    {
        return $this->dayMin;
    }

    /**
     * Returns max days
     *
     * @return integer
     */
    public function getMaxDays()
    {
        return $this->dayMax;
    }

    /**
     * Returns first skill type, min and max values
     */
    public function getFirstSkill(): array
    {
        return [$this->skillType1, $this->skillMin1, $this->skillMax1];
    }

    /**
     * Returns second skill type, min and max values
     */
    public function getSecondSkill(): array
    {
        return [$this->skillType2, $this->skillMin2, $this->skillMax2];
    }

    /**
     * Returns third skill type, min and max values
     */
    public function getThirdSkill(): array
    {
        return [$this->skillType3, $this->skillMin3, $this->skillMax3];
    }

    /**
     * Returns fourth skill type, min and max values
     */
    public function getFourthSkill(): array
    {
        return [$this->skillType4, $this->skillMin4, $this->skillMax4];
    }

    /**
     * Returns specialty id
     *
     * @return integer
     */
    public function getSpecialty()
    {
        return $this->specialty;
    }

    /**
     * Returns country id
     *
     * @return integer
     */
    public function getCountryId()
    {
        return $this->country;
    }

    /**
     * Returns min tsi
     *
     * @return integer
     */
    public function getMinTSI()
    {
        return $this->tsiMin;
    }

    /**
     * Returns max tsi
     *
     * @return integer
     */
    public function getMaxTSI()
    {
        return $this->tsiMax;
    }

    /**
     * Returns min price
     *
     * @param integer $countryCurrency (Constant taken from \PHT\Utils\Money class)
     * @return integer
     */
    public function getMinPrice($countryCurrency = null)
    {
        if ($countryCurrency !== null) {
            return Utils\Money::convert($this->priceMin, $countryCurrency);
        }
        return $this->priceMin;
    }

    /**
     * Returns max price
     *
     * @param integer $countryCurrency (Constant taken from \PHT\Utils\Money class)
     * @return integer
     */
    public function getMaxPrice($countryCurrency = null)
    {
        if ($countryCurrency !== null) {
            return Utils\Money::convert($this->priceMax, $countryCurrency);
        }
        return $this->priceMax;
    }

    /**
     * Returns page size
     *
     * @return integer
     */
    public function getSize()
    {
        return $this->pageSize;
    }

    /**
     * Returns page index
     *
     * @return integer
     */
    public function getPage()
    {
        return $this->pageIndex;
    }
}
