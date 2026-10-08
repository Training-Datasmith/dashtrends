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
        $outOfRange = $this->dayKey('1999-01-01');
        $gross = [
            'total_paid_tax_excl' => [$day2 => 50, $outOfRange => 999],
            'orders' => [$day2 => 2],
            'visits' => [$day2 => 20],
            'total_purchases' => [$day2 => 5],
            'total_expenses' => [$day2 => 1],
        ];

        $module = $this->newModule();
        $refined = $module->exposeRefineData('2020-01-01', '2020-01-03', $gross);
        $day1 = $this->dayKey('2020-01-01');
        $day3 = $this->dayKey('2020-01-03');

        foreach (['sales', 'orders', 'average_cart_value', 'visits', 'conversion_rate', 'net_profits'] as $metric) {
            $this->assertSame(0, $refined[$metric][$day1]);
            $this->assertSame(0, $refined[$metric][$day3]);
        }
        $this->assertSame(50, $refined['sales'][$day2]);
        $this->assertSame(2, $refined['orders'][$day2]);
        $this->assertSame(25, $refined['average_cart_value'][$day2]);
        $this->assertSame(20, $refined['visits'][$day2]);
        $this->assertSame(0.1, $refined['conversion_rate'][$day2]);
        $this->assertSame(44, $refined['net_profits'][$day2]);
    }

    public function testDerivedMetrics()
    {
        $day = $this->dayKey('2020-01-01');
        $gross = [
            'total_paid_tax_excl' => [$day => 100],
            'orders' => [$day => 4],
            'visits' => [$day => 40],
            'total_purchases' => [$day => 30],
            'total_expenses' => [$day => 10],
        ];

        $module = $this->newModule();
        $refined = $module->exposeRefineData('2020-01-01', '2020-01-01', $gross);

        $this->assertSame(25, $refined['average_cart_value'][$day]);
        $this->assertSame(0.1, $refined['conversion_rate'][$day]);
        $this->assertSame(60, $refined['net_profits'][$day]);
    }

    public function testZeroOrdersAndZeroVisitsDoNotDivide()
    {
        $day = $this->dayKey('2020-01-01');
        $gross = [
            'total_paid_tax_excl' => [$day => 80],
            'orders' => [$day => 0],
            'visits' => [$day => 0],
            'total_purchases' => [$day => 0],
            'total_expenses' => [$day => 0],
        ];

        $module = $this->newModule();
        $refined = $module->exposeRefineData('2020-01-01', '2020-01-01', $gross);

        $this->assertSame(0, $refined['average_cart_value'][$day]);
        $this->assertSame(0, $refined['conversion_rate'][$day]);
        $this->assertSame(80, $refined['sales'][$day]);
    }

    public function testNegativeSalesFromRefunds()
    {
        $day = $this->dayKey('2020-01-01');
        $gross = [
            'total_paid_tax_excl' => [$day => -20],
            'orders' => [$day => 2],
            'visits' => [$day => 10],
            'total_purchases' => [$day => 5],
            'total_expenses' => [$day => 5],
        ];

        $module = $this->newModule();
        $refined = $module->exposeRefineData('2020-01-01', '2020-01-01', $gross);

        $this->assertSame(-10, $refined['average_cart_value'][$day]);
        $this->assertSame(-30, $refined['net_profits'][$day]);
    }
}
