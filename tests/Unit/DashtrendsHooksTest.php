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

class DashtrendsHooksTest extends DashtrendsTestBase
{
    public function testMediaHookAddsJavascriptOnlyForTheDashboardController()
    {
        $module = $this->newModule();
        $module->context->controller = new AdminDashboardController();
        $module->hookActionAdminControllerSetMedia();

        $this->assertCount(1, ControllerStub::$registeredJsPaths);
        $this->assertContains('views/js/dashtrends.js', ControllerStub::$registeredJsPaths[0]);

        $module->context->controller = new AdminOrdersController();
        $module->hookActionAdminControllerSetMedia();
        $this->assertCount(1, ControllerStub::$registeredJsPaths);
    }

    public function testZoneTwoAssignsCurrencyAndRendersTheTemplate()
    {
        $module = $this->newModule();
        $context = Context::getContext();
        $result = $module->hookDashboardZoneTwo(array());

        $this->assertSame($context->currency, $context->smarty->assigned['currency']);
        $this->assertSame('dashboard_zone_two.tpl', $result);
        $this->assertSame('dashboard_zone_two.tpl', ModuleStubState::$lastDisplayTemplate);
    }

    public function testDashboardDataWithoutCompareFormatsTotalsAndOmitsTrends()
    {
        $day = $this->dayKey('2020-01-01');
        AdminStatsController::$visitsReturn = array($day => 40);
        AdminStatsController::$ordersReturn = array($day => 4);
        AdminStatsController::$totalSalesReturn = array($day => 200);
        AdminStatsController::$purchasesReturn = array($day => 80);
        AdminStatsController::$expensesReturn = array($day => 20);
        Db::$executeSResult = array(array('date' => '2020-01-01', 'orderSlips' => 50));

        $module = $this->newModule();
        $result = $module->hookDashboardData(array(
            'date_from' => '2020-01-01',
            'date_to' => '2020-01-01',
            'compare_from' => null,
            'compare_to' => null,
        ));

        $this->assertSame('P:150:EUR <small>Tax excl.</small>', $result['data_value']['sales_score']);
        $this->assertSame('N:4', $result['data_value']['orders_score']);
        $this->assertSame('P:37.5:EUR <small>Tax excl.</small>', $result['data_value']['cart_value_score']);
        $this->assertSame('N:40', $result['data_value']['visits_score']);
        $this->assertSame('10%', $result['data_value']['conversion_rate_score']);
        $this->assertSame('P:50:EUR <small>Tax excl.</small>', $result['data_value']['net_profits_score']);
        $this->assertNull($result['data_trends']);
        $this->assertCount(6, $result['data_chart']['dash_trends_chart1']['data']);

        $contextCurrency = Context::getContext()->currency;
        $this->assertNotSame($contextCurrency, $module->currency);
        $this->assertSame($contextCurrency->iso_code, $module->currency->iso_code);
        $module->currency->iso_code = 'USD';
        $this->assertSame('EUR', $contextCurrency->iso_code);
    }

    public function testDashboardDataWithCompareIncludesTrendsAndAlignedChart()
    {
        $currentFrom = '2020-01-01';
        $currentTo = '2020-01-02';
        $compareFrom = '2019-12-01';
        $day1 = $this->dayKey('2020-01-01');
        $day2 = $this->dayKey('2020-01-02');
        $compareDay1 = $this->dayKey('2019-12-01');
        $compareDay2 = $this->dayKey('2019-12-02');

        AdminStatsController::$visitsByFrom = array(
            $currentFrom => array($day1 => 10, $day2 => 10),
            $compareFrom => array($compareDay1 => 5, $compareDay2 => 5),
        );
        AdminStatsController::$ordersByFrom = array(
            $currentFrom => array($day1 => 2, $day2 => 2),
            $compareFrom => array($compareDay1 => 1, $compareDay2 => 1),
        );
        AdminStatsController::$totalSalesByFrom = array(
            $currentFrom => array($day1 => 100, $day2 => 100),
            $compareFrom => array($compareDay1 => 50, $compareDay2 => 50),
        );
        AdminStatsController::$purchasesByFrom = array(
            $currentFrom => array($day1 => 0, $day2 => 0),
            $compareFrom => array($compareDay1 => 0, $compareDay2 => 0),
        );
        AdminStatsController::$expensesByFrom = array(
            $currentFrom => array($day1 => 0, $day2 => 0),
            $compareFrom => array($compareDay1 => 0, $compareDay2 => 0),
        );
        Db::$executeSResult = array();

        $module = $this->newModule();
        $result = $module->hookDashboardData(array(
            'date_from' => $currentFrom,
            'date_to' => $currentTo,
            'compare_from' => $compareFrom,
            'compare_to' => '2019-12-02',
        ));

        $this->assertSame('up', $result['data_trends']['sales_score_trends']['way']);
        $this->assertSame('+100%', $result['data_trends']['sales_score_trends']['value']);
        $this->assertCount(12, $result['data_chart']['dash_trends_chart1']['data']);

        $compareSeries = null;
        foreach ($result['data_chart']['dash_trends_chart1']['data'] as $series) {
            if ($series['id'] === 'sales_compare') {
                $compareSeries = $series;
                break;
            }
        }
        $this->assertNotNull($compareSeries);
        $this->assertSame($day1, $compareSeries['values'][0][0]);
        $this->assertSame($day2, $compareSeries['values'][1][0]);
        $this->assertSame('line_chart_trends', $result['data_chart']['dash_trends_chart1']['chart_type']);
    }

    public function testSecondCallWithoutCompareDropsPreviousTrends()
    {
        Db::$executeSResult = array();
        $day = $this->dayKey('2020-01-01');
        AdminStatsController::$totalSalesReturn = array($day => 10);
        AdminStatsController::$ordersReturn = array($day => 1);
        AdminStatsController::$visitsReturn = array($day => 1);

        $module = $this->newModule();
        $module->hookDashboardData(array(
            'date_from' => '2020-01-01',
            'date_to' => '2020-01-01',
            'compare_from' => '2019-01-01',
            'compare_to' => '2019-01-01',
        ));

        $second = $module->hookDashboardData(array(
            'date_from' => '2020-01-01',
            'date_to' => '2020-01-01',
            'compare_from' => '0000-00-00',
            'compare_to' => '2019-01-01',
        ));

        $this->assertNull($second['data_trends']);
        $this->assertCount(6, $second['data_chart']['dash_trends_chart1']['data']);
    }

    public function testCompareFromZeroDateIsIgnored()
    {
        Db::$executeSResult = array();
        $day = $this->dayKey('2020-01-01');
        AdminStatsController::$totalSalesReturn = array($day => 10);
        AdminStatsController::$ordersReturn = array($day => 1);
        AdminStatsController::$visitsReturn = array($day => 1);

        $module = $this->newModule();
        $module->hookDashboardData(array(
            'date_from' => '2020-01-01',
            'date_to' => '2020-01-01',
            'compare_from' => '0000-00-00',
            'compare_to' => '2019-01-01',
        ));

        $getDataCalls = 0;
        foreach (AdminStatsController::$calls as $call) {
            if ($call['method'] === 'getTotalSales') {
                ++$getDataCalls;
            }
        }
        $this->assertSame(1, $getDataCalls);
    }
}
