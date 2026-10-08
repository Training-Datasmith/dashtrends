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


class DashtrendsRefineDataTest extends DashtrendsTestBase
{
    public function testMissingDaysAndMissingKeysBecomeZero()
    {
        $day2 = $this->dayKey('2020-01-02');
        $gross = array(
            'total_paid_tax_excl' => array($day2 => 50),
            'orders' => array($day2 => 2),
            'visits' => array($day2 => 20),
            'total_purchases' => array($day2 => 5),
            'total_expenses' => array($day2 => 1),
            'total_paid_tax_excl_extra' => array($this->dayKey('1999-01-01') => 999),
        );

        $module = $this->newModule();
        $refined = $module->exposeRefineData('2020-01-01', '2020-01-03', $gross);
        $day1 = $this->dayKey('2020-01-01');
        $day3 = $this->dayKey('2020-01-03');

        $this->assertSame(0, $refined['sales'][$day1]);
        $this->assertSame(50, $refined['sales'][$day2]);
        $this->assertSame(0, $refined['sales'][$day3]);
        $this->assertSame(0, $refined['orders'][$day1]);
        $this->assertSame(2, $refined['orders'][$day2]);
    }

    public function testDerivedMetrics()
    {
        $day = $this->dayKey('2020-01-01');
        $gross = array(
            'total_paid_tax_excl' => array($day => 100),
            'orders' => array($day => 4),
            'visits' => array($day => 40),
            'total_purchases' => array($day => 30),
            'total_expenses' => array($day => 10),
        );

        $module = $this->newModule();
        $refined = $module->exposeRefineData('2020-01-01', '2020-01-01', $gross);

        $this->assertSame(25, $refined['average_cart_value'][$day]);
        $this->assertEquals(0.1, $refined['conversion_rate'][$day]);
        $this->assertSame(60, $refined['net_profits'][$day]);
    }

    public function testZeroOrdersAndZeroVisitsDoNotDivide()
    {
        $day = $this->dayKey('2020-01-01');
        $gross = array(
            'total_paid_tax_excl' => array($day => 80),
            'orders' => array($day => 0),
            'visits' => array($day => 0),
            'total_purchases' => array($day => 0),
            'total_expenses' => array($day => 0),
        );

        $module = $this->newModule();
        $refined = $module->exposeRefineData('2020-01-01', '2020-01-01', $gross);

        $this->assertSame(0, $refined['average_cart_value'][$day]);
        $this->assertSame(0, $refined['conversion_rate'][$day]);
        $this->assertSame(80, $refined['sales'][$day]);
    }

    public function testNegativeSalesFromRefunds()
    {
        $day = $this->dayKey('2020-01-01');
        $gross = array(
            'total_paid_tax_excl' => array($day => -20),
            'orders' => array($day => 2),
            'visits' => array($day => 10),
            'total_purchases' => array($day => 5),
            'total_expenses' => array($day => 5),
        );

        $module = $this->newModule();
        $refined = $module->exposeRefineData('2020-01-01', '2020-01-01', $gross);

        $this->assertSame(-10, $refined['average_cart_value'][$day]);
        $this->assertSame(-30, $refined['net_profits'][$day]);
    }
}
