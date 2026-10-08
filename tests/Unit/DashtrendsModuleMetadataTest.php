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


class DashtrendsModuleMetadataTest extends DashtrendsTestBase
{
    public function testConstructorSetsModuleIdentity()
    {
        $module = $this->newModule();

        $this->assertSame('dashtrends', $module->name);
        $this->assertSame('administration', $module->tab);
        $this->assertSame('2.1.3', $module->version);
        $this->assertSame('PrestaShop', $module->author);
        $this->assertSame('Dashboard Trends', $module->displayName);
        $this->assertSame(
            'Enrich your dashboard: display a graphical representation of your store’s development.',
            $module->description
        );
        $this->assertSame('1.7.6.0', $module->ps_versions_compliancy['min']);
        $this->assertSame(_PS_VERSION_, $module->ps_versions_compliancy['max']);
    }

    public function testInstallRegistersDashboardHooks()
    {
        Module::setInstallResult(true);
        $module = $this->newModule();

        $this->assertTrue($module->install());
        $this->assertSame(
            array('dashboardZoneTwo', 'dashboardData', 'actionAdminControllerSetMedia'),
            Module::getRegisteredHooks()
        );
    }

    public function testInstallStopsWhenParentInstallFails()
    {
        Module::setInstallResult(false);
        $module = $this->newModule();

        $this->assertFalse($module->install());
        $this->assertSame(array(), Module::getRegisteredHooks());
    }

    public function testInstallStopsWhenAHookFails()
    {
        Module::setInstallResult(true);
        Module::setRegisterHookResults(array(true, false));
        $module = $this->newModule();

        $this->assertFalse($module->install());
        $this->assertCount(2, Module::getRegisteredHooks());
    }

    public function testUpgrade210UnregistersLiveUpdateHook()
    {
        require_once dirname(__DIR__) . '/../upgrade/upgrade-2.1.0.php';

        $stub = new UpgradeModuleStub();
        $this->assertTrue(upgrade_module_2_1_0($stub));
        $this->assertSame(array('actionOrderStatusPostUpdate'), $stub->unregisterHookCalls);

        $stubFail = new UpgradeModuleStub();
        $stubFail->returnFalse = true;
        $this->assertFalse(upgrade_module_2_1_0($stubFail));
    }
}

class UpgradeModuleStub
{
    public $unregisterHookCalls = array();
    public $returnFalse = false;

    public function unregisterHook($hook)
    {
        $this->unregisterHookCalls[] = $hook;

        return !$this->returnFalse;
    }
}
