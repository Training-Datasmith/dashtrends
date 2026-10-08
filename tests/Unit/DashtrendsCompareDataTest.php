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
class DashtrendsCompareDataTest extends DashtrendsTestBase
{
    /**
     * @dataProvider ratioTrendProvider
     */
    public function testRatioTrendValues($current, $previous, $expectedValue)
    {
        $module = $this->newModule();
        $this->assertSame($expectedValue, $module->exposeFormatRatioTrendValue($current, $previous));
    }

    public function ratioTrendProvider()
    {
        return [
            [0, 0, '0%'],
            [200, 100, '+100%'],
            [100, 200, '-50%'],
            [100, 100, '0%'],
            [50, 0, '+&infin;'],
        ];
    }

    /**
     * @dataProvider conversionTrendProvider
     */
    public function testConversionTrendValues($current, $previous, $expectedValue)
    {
        $module = $this->newModule();
        $this->assertSame($expectedValue, $module->exposeFormatConversionTrendValue($current, $previous));
    }

    public function conversionTrendProvider()
    {
        return [
            [0, 0, '0 points'],
            [0.25, 0.125, '+12.5 points'],
            [0.125, 0.25, '-12.5 points'],
            [0.05, 0, '+5 points'],
        ];
    }

    public function testCompareDataUsesWayForSales()
    {
        $module = $this->newModule();
        $base = [
            'sales' => 0,
            'orders' => 0,
            'average_cart_value' => 0,
            'visits' => 0,
            'conversion_rate' => 0,
            'net_profits' => 0,
        ];

        $up = $base;
        $up['sales'] = 10;
        $result = $module->exposeCompareData($up, $base);
        $this->assertSame('up', $result['sales_score_trends']['way']);
    }

    public function testCompareDataAllZeroBaselinesReturnZeroPercentAndRightWay()
    {
        $zero = [
            'sales' => 0,
            'orders' => 0,
            'average_cart_value' => 0,
            'visits' => 0,
            'conversion_rate' => 0,
            'net_profits' => 0,
        ];

        $module = $this->newModule();
        $result = $module->exposeCompareData($zero, $zero);

        $this->assertTrendPair($result, 'sales_score_trends', 'right', '0%');
        $this->assertTrendPair($result, 'orders_score_trends', 'right', '0%');
        $this->assertTrendPair($result, 'cart_value_score_trends', 'right', '0%');
        $this->assertTrendPair($result, 'visits_score_trends', 'right', '0%');
        $this->assertTrendPair($result, 'conversion_rate_score_trends', 'right', '0 points');
        $this->assertTrendPair($result, 'net_profits_score_trends', 'right', '0%');
    }

    public function testCompareDataConversionFromZeroUsesPointDelta()
    {
        $previous = [
            'sales' => 0,
            'orders' => 0,
            'average_cart_value' => 0,
            'visits' => 0,
            'conversion_rate' => 0,
            'net_profits' => 0,
        ];
        $current = $previous;
        $current['conversion_rate'] = 0.05;

        $module = $this->newModule();
        $result = $module->exposeCompareData($current, $previous);

        $this->assertTrendPair($result, 'sales_score_trends', 'right', '0%');
        $this->assertTrendPair($result, 'orders_score_trends', 'right', '0%');
        $this->assertTrendPair($result, 'cart_value_score_trends', 'right', '0%');
        $this->assertTrendPair($result, 'visits_score_trends', 'right', '0%');
        $this->assertTrendPair($result, 'conversion_rate_score_trends', 'up', '+5 points');
        $this->assertTrendPair($result, 'net_profits_score_trends', 'right', '0%');
    }

    public function testCompareDataPositiveBaselinesFormatAllSixMetrics()
    {
        $current = [
            'sales' => 300,
            'orders' => 4,
            'average_cart_value' => 75,
            'visits' => 110,
            'conversion_rate' => 0.25,
            'net_profits' => 90,
        ];
        $previous = [
            'sales' => 100,
            'orders' => 8,
            'average_cart_value' => 50,
            'visits' => 100,
            'conversion_rate' => 0.125,
            'net_profits' => 100,
        ];

        $module = $this->newModule();
        $result = $module->exposeCompareData($current, $previous);

        $this->assertTrendPair($result, 'sales_score_trends', 'up', '+200%');
        $this->assertTrendPair($result, 'orders_score_trends', 'down', '-50%');
        $this->assertTrendPair($result, 'cart_value_score_trends', 'up', '+50%');
        $this->assertTrendPair($result, 'visits_score_trends', 'up', '+10%');
        $this->assertTrendPair($result, 'conversion_rate_score_trends', 'up', '+12.5 points');
        $this->assertTrendPair($result, 'net_profits_score_trends', 'down', '-10%');
    }

    private function assertTrendPair(array $result, $key, $expectedWay, $expectedValue)
    {
        $this->assertSame($expectedWay, $result[$key]['way']);
        $this->assertSame($expectedValue, $result[$key]['value']);
    }
}
