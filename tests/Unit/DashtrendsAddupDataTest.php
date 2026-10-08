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


class DashtrendsAddupDataTest extends DashtrendsTestBase
{
    public function testTotalsRecomputeRatiosFromSums()
    {
        $day1 = $this->dayKey('2020-01-01');
        $day2 = $this->dayKey('2020-01-02');
        $data = array(
            'sales' => array($day1 => 100, $day2 => 100),
            'orders' => array($day1 => 1, $day2 => 3),
            'visits' => array($day1 => 10, $day2 => 30),
            'average_cart_value' => array($day1 => 100, $day2 => 33.333333),
            'conversion_rate' => array($day1 => 0.1, $day2 => 0.1),
            'net_profits' => array($day1 => 40, $day2 => 60),
        );

        $module = $this->newModule();
        $sum = $module->exposeAddupData($data);

        $this->assertSame(200, $sum['sales']);
        $this->assertSame(4, $sum['orders']);
        $this->assertSame(50, $sum['average_cart_value']);
        $this->assertSame(40, $sum['visits']);
        $this->assertSame(0.1, $sum['conversion_rate']);
        $this->assertSame(100, $sum['net_profits']);
    }

    public function testZeroOrdersWithNonZeroSalesIsZeroAverage()
    {
        $day = $this->dayKey('2020-01-01');
        $data = array(
            'sales' => array($day => 100),
            'orders' => array($day => 0),
            'visits' => array($day => 0),
            'average_cart_value' => array($day => 100),
            'conversion_rate' => array($day => 0),
            'net_profits' => array($day => 100),
        );

        $module = $this->newModule();
        $sum = $module->exposeAddupData($data);
        $this->assertSame(0, $sum['average_cart_value']);

        $data['sales'] = array($day => -100);
        $sumNegative = $module->exposeAddupData($data);
        $this->assertSame(0, $sumNegative['average_cart_value']);
    }

    public function testZeroSalesAndZeroVisits()
    {
        $day = $this->dayKey('2020-01-01');
        $data = array(
            'sales' => array($day => 0),
            'orders' => array($day => 0),
            'visits' => array($day => 0),
            'average_cart_value' => array($day => 0),
            'conversion_rate' => array($day => 0),
            'net_profits' => array($day => 0),
        );

        $module = $this->newModule();
        $sum = $module->exposeAddupData($data);

        $this->assertSame(0, $sum['average_cart_value']);
        $this->assertSame(0, $sum['conversion_rate']);
    }
}
