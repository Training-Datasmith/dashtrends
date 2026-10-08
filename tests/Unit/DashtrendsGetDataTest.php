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


class DashtrendsGetDataTest extends DashtrendsTestBase
{
    public function testSimulationFillsEachDayFromTheFormulas()
    {
        Configuration::set('PS_DASHBOARD_SIMULATION', 1);
        $module = $this->newModule();
        $data = $module->exposeGetData('2020-01-01', '2020-01-03');

        $this->assertSame(array(), AdminStatsController::$calls);
        $this->assertCount(3, $data['visits']);

        foreach ($data['visits'] as $timestamp => $visits) {
            $this->assertGreaterThanOrEqual(2000, $visits);
            $this->assertLessThanOrEqual(20000, $visits);
            $this->assertGreaterThanOrEqual(0.8, $data['conversion_rate'][$timestamp]);
            $this->assertLessThanOrEqual(2.5, $data['conversion_rate'][$timestamp]);
            $this->assertGreaterThanOrEqual(60, $data['average_cart_value'][$timestamp]);
            $this->assertLessThanOrEqual(200, $data['average_cart_value'][$timestamp]);
            $expectedOrders = round($visits * $data['conversion_rate'][$timestamp] / 100);
            $this->assertSame($expectedOrders, $data['orders'][$timestamp]);
            $expectedSales = $expectedOrders * $data['average_cart_value'][$timestamp];
            $this->assertSame($expectedSales, $data['total_paid_tax_excl'][$timestamp]);
            $this->assertGreaterThanOrEqual(
                $data['total_paid_tax_excl'][$timestamp] * 0.5,
                $data['total_purchases'][$timestamp]
            );
            $this->assertLessThanOrEqual(
                $data['total_paid_tax_excl'][$timestamp] * 0.7,
                $data['total_purchases'][$timestamp]
            );
            $this->assertGreaterThanOrEqual(0, $data['total_expenses'][$timestamp]);
            $this->assertLessThanOrEqual(
                $data['total_paid_tax_excl'][$timestamp] * 0.1,
                $data['total_expenses'][$timestamp]
            );
        }
    }

    public function testSimulationStringZeroIsOff()
    {
        Configuration::set('PS_DASHBOARD_SIMULATION', '0');
        AdminStatsController::$visitsReturn = array();
        AdminStatsController::$ordersReturn = array();
        AdminStatsController::$totalSalesReturn = array();
        AdminStatsController::$purchasesReturn = array();
        AdminStatsController::$expensesReturn = array();
        Db::$executeSResult = array();

        $module = $this->newModule();
        $module->exposeGetData('2020-01-01', '2020-01-01');

        $this->assertNotSame(array(), AdminStatsController::$calls);
    }

    public function testLiveDataPassesDatesThroughAndSubtractsRefunds()
    {
        $day = $this->dayKey('2020-01-01');
        AdminStatsController::$visitsReturn = array($day => 40);
        AdminStatsController::$ordersReturn = array($day => 4);
        AdminStatsController::$totalSalesReturn = array($day => 200);
        AdminStatsController::$purchasesReturn = array($day => 11);
        AdminStatsController::$expensesReturn = array($day => 22);
        Db::$executeSResult = array(array('date' => '2020-01-01', 'orderSlips' => 50));

        $module = $this->newModule();
        $data = $module->exposeGetData('2020-01-01', '2020-01-03');

        $this->assertSame(150, $data['total_paid_tax_excl'][$day]);
        $this->assertSame(40, $data['visits'][$day]);
        $this->assertSame(4, $data['orders'][$day]);
        $this->assertSame(11, $data['total_purchases'][$day]);
        $this->assertSame(22, $data['total_expenses'][$day]);

        $found = false;
        foreach (AdminStatsController::$calls as $call) {
            if ($call['method'] === 'getVisits' && $call['args'][1] === '2020-01-01' && $call['args'][2] === '2020-01-03') {
                $found = true;
            }
        }
        $this->assertTrue($found);
    }

    public function testFutureEndDateIsCappedAtNow()
    {
        Configuration::set('PS_DASHBOARD_SIMULATION', 1);
        $module = $this->newModule();
        $data = $module->exposeGetData('2000-01-01', '2099-12-31');

        $todayMidnight = strtotime(gmdate('Y-m-d') . ' 00:00:00');
        $keys = array_keys($data['visits']);
        $this->assertLessThanOrEqual($todayMidnight, max($keys));
        $this->assertGreaterThanOrEqual($this->dayKey('2000-01-01'), min($keys));
        $expectedDays = (int) floor(($todayMidnight - $this->dayKey('2000-01-01')) / 86400) + 1;
        $this->assertCount($expectedDays, $keys);
    }

    public function testWhollyFutureRangeIsEmpty()
    {
        Configuration::set('PS_DASHBOARD_SIMULATION', 1);
        $module = $this->newModule();
        $data = $module->exposeGetData('2099-01-01', '2099-01-03');

        $this->assertSame(array(), $data['visits']);
        $this->assertSame(array(), $data['orders']);
        $this->assertSame(array(), $data['total_paid_tax_excl']);
    }
}
