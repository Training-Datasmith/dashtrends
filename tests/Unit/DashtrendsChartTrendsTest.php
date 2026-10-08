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


class DashtrendsChartTrendsTest extends DashtrendsTestBase
{
    public function testSeriesOrderColorsAndDisabledFlags()
    {
        $day1 = $this->dayKey('2020-01-01');
        $day2 = $this->dayKey('2020-01-02');
        $module = $this->newModule();
        $module->setDashboardData(array(
            'sales' => array($day1 => 1, $day2 => 2),
            'orders' => array($day1 => 1, $day2 => 2),
            'average_cart_value' => array($day1 => 1, $day2 => 2),
            'visits' => array($day1 => 1, $day2 => 2),
            'conversion_rate' => array($day1 => 0.1, $day2 => 0.2),
            'net_profits' => array($day1 => 1, $day2 => 2),
        ));
        $module->setDashboardDataCompare(null);

        $chart = $module->getChartTrends();

        $this->assertSame('line_chart_trends', $chart['chart_type']);
        $this->assertSame('Y-m-d', $chart['date_format']);
        $this->assertCount(6, $chart['data']);
        $this->assertSame('sales', $chart['data'][0]['id']);
        $this->assertFalse($chart['data'][0]['disabled']);
        $this->assertTrue($chart['data'][1]['disabled']);
        $this->assertSame('#1777B6', $chart['data'][0]['color']);
        $this->assertSame('#2CA121', $chart['data'][1]['color']);
        $this->assertSame(array(array($day1, 1), array($day2, 2)), $chart['data'][0]['values']);
    }

    public function testCompareSeriesAreInterleaved()
    {
        $day1 = $this->dayKey('2020-01-01');
        $module = $this->newModule();
        $module->setDashboardData(array(
            'sales' => array($day1 => 1),
            'orders' => array($day1 => 1),
            'average_cart_value' => array($day1 => 1),
            'visits' => array($day1 => 1),
            'conversion_rate' => array($day1 => 0.1),
            'net_profits' => array($day1 => 1),
        ));
        $module->setDashboardDataCompare(array(
            'sales' => array($day1 => 9),
            'orders' => array($day1 => 9),
            'average_cart_value' => array($day1 => 9),
            'visits' => array($day1 => 9),
            'conversion_rate' => array($day1 => 0.9),
            'net_profits' => array($day1 => 9),
        ));

        $chart = $module->getChartTrends();
        $this->assertCount(12, $chart['data']);
        $this->assertSame('sales', $chart['data'][0]['id']);
        $this->assertSame('sales_compare', $chart['data'][1]['id']);
        $this->assertSame('#A5CEE4', $chart['data'][1]['color']);
        $this->assertSame('Sales (previous period)', $chart['data'][1]['key']);
    }

    public function testEmptySeriesStillProducesAnEmptyValuesList()
    {
        $day1 = $this->dayKey('2020-01-01');
        $module = $this->newModule();
        $module->setDashboardData(array(
            'sales' => array(),
            'orders' => array($day1 => 1),
            'average_cart_value' => array($day1 => 1),
            'visits' => array($day1 => 1),
            'conversion_rate' => array($day1 => 0.1),
            'net_profits' => array($day1 => 1),
        ));

        $chart = $module->getChartTrends();
        $salesSeries = $chart['data'][0];
        $this->assertSame('sales', $salesSeries['id']);
        $this->assertSame(array(), $salesSeries['values']);
    }
}
