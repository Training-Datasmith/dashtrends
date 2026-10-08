<?php
/**
 * Copyright since 2007 PrestaShop SA and Contributors
 * PrestaShop is an International Registered Trademark & Property of PrestaShop SA
 *
 * NOTICE OF LICENSE
 *
 * This source file is subject to the Academic Free License 3.0 (AFL-3.0)
 * that is bundled with this package in the file LICENSE.md.
 * It is also available through the world-wide-web at this URL:
 * https://opensource.org/licenses/AFL-3.0
 * If you did not receive a copy of the license and are unable to
 * obtain it through the world-wide-web, please send an email
 * to license@prestashop.com so we can send you a copy immediately.
 *
 * DISCLAIMER
 *
 * Do not edit or add to this file if you wish to upgrade PrestaShop to newer
 * versions in the future. If you wish to customize PrestaShop for your
 * needs please refer to https://devdocs.prestashop.com/ for more information.
 *
 * @author    PrestaShop SA and Contributors <contact@prestashop.com>
 * @copyright Since 2007 PrestaShop SA and Contributors
 * @license   https://opensource.org/licenses/AFL-3.0 Academic Free License 3.0 (AFL-3.0)
 */


class DashtrendsTranslateCompareDataTest extends DashtrendsTestBase
{
    public function testEqualLengthRangesMapOneToOne()
    {
        $day1 = $this->dayKey('2020-01-01');
        $day2 = $this->dayKey('2020-01-02');
        $day3 = $this->dayKey('2020-01-03');
        $compare1 = $this->dayKey('2019-12-01');
        $compare2 = $this->dayKey('2019-12-02');
        $compare3 = $this->dayKey('2019-12-03');

        $normal = array('sales' => array($day1 => 1, $day2 => 2, $day3 => 3));
        $compare = array('sales' => array($compare1 => 10, $compare2 => 20, $compare3 => 30));

        $module = $this->newModule();
        $translated = $module->exposeTranslateCompareData($normal, $compare);

        $this->assertSame(10, $translated['sales'][$day1]);
        $this->assertSame(20, $translated['sales'][$day2]);
        $this->assertSame(30, $translated['sales'][$day3]);
    }

    public function testSingleCompareDayLandsOnTheCurrentStart()
    {
        $day1 = $this->dayKey('2020-01-01');
        $compare1 = $this->dayKey('2019-12-15');

        $normal = array('sales' => array($day1 => 5));
        $compare = array('sales' => array($compare1 => 99));

        $module = $this->newModule();
        $translated = $module->exposeTranslateCompareData($normal, $compare);

        $this->assertArrayHasKey($day1, $translated['sales']);
        $this->assertSame(99, $translated['sales'][$day1]);
        $this->assertArrayNotHasKey('0', $translated['sales']);
    }

    public function testLongerCompareRangeScalesOntoTheCurrentRange()
    {
        $day1 = $this->dayKey('2020-01-01');
        $day2 = $this->dayKey('2020-01-02');
        $compare1 = $this->dayKey('2019-12-01');
        $compare2 = $this->dayKey('2019-12-02');
        $compare3 = $this->dayKey('2019-12-03');
        $compare4 = $this->dayKey('2019-12-04');

        $normal = array('sales' => array($day1 => 1, $day2 => 2));
        $compare = array('sales' => array($compare1 => 10, $compare2 => 20, $compare3 => 30, $compare4 => 40));

        $module = $this->newModule();
        $translated = $module->exposeTranslateCompareData($normal, $compare);

        $this->assertSame(10, $translated['sales'][$day1]);
        $this->assertSame(40, $translated['sales'][$day2]);
    }

    public function testEmptyCurrentSeriesYieldsAnEmptyTranslation()
    {
        $compare1 = $this->dayKey('2019-12-01');
        $normal = array('sales' => array());
        $compare = array('sales' => array($compare1 => 10));

        $module = $this->newModule();
        $translated = $module->exposeTranslateCompareData($normal, $compare);

        $this->assertSame(array(), $translated['sales']);
    }
}
