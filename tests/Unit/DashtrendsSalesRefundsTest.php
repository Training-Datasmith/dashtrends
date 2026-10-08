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
class DashtrendsSalesRefundsTest extends DashtrendsTestBase
{
    public function testDayRefundsAreKeyedByTimestamp()
    {
        Db::$executeSResult = [
            ['date' => '2020-01-01', 'orderSlips' => 20],
            ['date' => '2020-01-02', 'orderSlips' => 3],
        ];

        $module = $this->newModule();
        $refunds = $module->exposeGetRefunds('2020-01-01', '2020-01-03', 'day');

        $this->assertSame(20, $refunds[$this->dayKey('2020-01-01')]);
        $this->assertSame(3, $refunds[$this->dayKey('2020-01-02')]);
        $this->assertRegExp('/GROUP\\s+BY\\s+LEFT\\s*\\(\\s*`?o`?\\.invoice_date\\s*,\\s*10\\s*\\)/i', Db::$lastSql);
    }

    public function testMonthRefundsUseTheFirstOfTheMonth()
    {
        Db::$executeSResult = [['date' => '2020-01', 'orderSlips' => 15]];

        $module = $this->newModule();
        $refunds = $module->exposeGetRefunds('2020-01-01', '2020-03-31', 'month');

        $this->assertSame(15, $refunds[strtotime('2020-01-01 00:00:00')]);
        $this->assertRegExp('/GROUP\\s+BY\\s+LEFT\\s*\\(\\s*`?o`?\\.invoice_date\\s*,\\s*7\\s*\\)/i', Db::$lastSql);
    }

    public function testScalarRefundUsesGetValue()
    {
        Db::$getValueResult = 42;

        $module = $this->newModule();
        $refunds = $module->exposeGetRefunds('2020-01-01', '2020-01-31', false);

        $this->assertSame(42, $refunds);
        $this->assertNotContains('GROUP BY', Db::$lastSql);
    }

    public function testDatesArePassedThroughPsql()
    {
        Db::$executeSResult = [];

        $module = $this->newModule();
        $module->exposeGetRefunds('2020-01-01" OR 1=1 --', '2020-01-31', 'day');

        $this->assertContains('2020-01-01\" OR 1=1 --', Db::$lastSql);
        $this->assertNotContains('2020-01-01" OR 1=1 --', Db::$lastSql);
    }

    public function testDaySubtractsMatchingRefunds()
    {
        $day = $this->dayKey('2020-01-01');
        AdminStatsController::$totalSalesReturn = [$day => '100'];
        Db::$executeSResult = [['date' => '2020-01-01', 'orderSlips' => 30]];

        $module = $this->newModule();
        $result = $module->exposeGetTotalSalesWithRefunds('2020-01-01', '2020-01-01', 'day');

        $this->assertSame(70, $result[$day]);
    }

    public function testScalarSubtracts()
    {
        AdminStatsController::$totalSalesReturn = 1000;
        Db::$getValueResult = 150;

        $module = $this->newModule();
        $result = $module->exposeGetTotalSalesWithRefunds('2020-01-01', '2020-01-31', false);

        $this->assertSame(850, $result);
    }
}
