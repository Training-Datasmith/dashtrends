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
        return array(
            array(0, 0, '0%'),
            array(200, 100, '+100%'),
            array(100, 200, '-50%'),
            array(100, 100, '0%'),
            array(50, 0, '+&infin;'),
        );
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
        return array(
            array(0, 0, '0 points'),
            array(0.25, 0.125, '+12.5 points'),
            array(0.125, 0.25, '-12.5 points'),
            array(0.05, 0, '+5 points'),
        );
    }

    public function testCompareDataUsesWayForSales()
    {
        $module = $this->newModule();
        $base = array(
            'sales' => 0,
            'orders' => 0,
            'average_cart_value' => 0,
            'visits' => 0,
            'conversion_rate' => 0,
            'net_profits' => 0,
        );

        $up = $base;
        $up['sales'] = 10;
        $result = $module->exposeCompareData($up, $base);
        $this->assertSame('up', $result['sales_score_trends']['way']);
    }
}
