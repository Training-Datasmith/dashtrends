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

function pSQL($string, $htmlOK = false)
{
    return addslashes($string);
}

class PrestaShopDatabaseException extends Exception
{
}

class Module
{
    public $name;
    public $tab;
    public $version;
    public $author;
    public $displayName;
    public $description;
    public $ps_versions_compliancy;
    public $context;
    public $_path = '/modules/dashtrends/';

    private static $installResult = true;
    private static $registerHookResults = array();
    private static $registeredHooks = array();

    public function __construct()
    {
        $this->context = Context::getContext();
    }

    public function trans($id, $parameters = array(), $domain = null, $locale = null)
    {
        return $id;
    }

    public function install()
    {
        return self::$installResult;
    }

    public function registerHook($hookName)
    {
        self::$registeredHooks[] = $hookName;

        if (isset(self::$registerHookResults[count(self::$registeredHooks) - 1])) {
            return self::$registerHookResults[count(self::$registeredHooks) - 1];
        }

        return true;
    }

    public function display($file, $template)
    {
        ModuleStubState::$lastDisplayTemplate = $template;

        return $template;
    }

    public static function resetStubState()
    {
        self::$installResult = true;
        self::$registerHookResults = array();
        self::$registeredHooks = array();
        ModuleStubState::$lastDisplayTemplate = null;
    }

    public static function setInstallResult($result)
    {
        self::$installResult = $result;
    }

    public static function setRegisterHookResults(array $results)
    {
        self::$registerHookResults = $results;
    }

    public static function getRegisteredHooks()
    {
        return self::$registeredHooks;
    }
}

class ModuleStubState
{
    public static $lastDisplayTemplate;
}

class Configuration
{
    private static $values = array();

    public static function get($key)
    {
        return isset(self::$values[$key]) ? self::$values[$key] : false;
    }

    public static function set($key, $value)
    {
        self::$values[$key] = $value;
    }

    public static function resetStubState()
    {
        self::$values = array();
    }
}

class LocaleStub
{
    public function formatPrice($amount, $iso)
    {
        return 'P:' . $amount . ':' . $iso;
    }

    public function formatNumber($number)
    {
        return 'N:' . $number;
    }
}

class LanguageStub
{
    public $date_format_lite = 'Y-m-d';
}

class SmartyStub
{
    public $assigned = array();

    public function assign($data)
    {
        foreach ($data as $key => $value) {
            $this->assigned[$key] = $value;
        }
    }
}

class ControllerStub
{
    public $jsFiles = array();

    public static $registeredJsPaths = array();

    public function addJs($path)
    {
        self::$registeredJsPaths[] = $path;
        $this->jsFiles[] = $path;
    }
}

class AdminDashboardController extends ControllerStub
{
}

class AdminOrdersController extends ControllerStub
{
}

class CurrencyStub
{
    public $iso_code = 'EUR';
    public $format = 1;
    public $sign = '€';
    public $blank = 0;
}

class Context
{
    /** @var Context */
    private static $instance;

    public $currency;
    public $controller;
    public $smarty;
    public $language;

    /** @var LocaleStub */
    private $locale;

    public function __construct()
    {
        $this->currency = new CurrencyStub();
        $this->controller = new ControllerStub();
        $this->smarty = new SmartyStub();
        $this->language = new LanguageStub();
        $this->locale = new LocaleStub();
    }

    public static function getContext()
    {
        if (!self::$instance) {
            self::$instance = new self();
        }

        return self::$instance;
    }

    public function getCurrentLocale()
    {
        return $this->locale;
    }

    public static function resetStubState()
    {
        self::$instance = new self();
    }
}

class Shop
{
    public static function addSqlRestriction($share = false, $alias = null)
    {
        return ' AND o.id_shop = 1';
    }

    public static function resetStubState()
    {
    }
}

class AdminStatsController
{
    public static $visitsReturn = array();
    public static $ordersReturn = array();
    public static $totalSalesReturn = array();
    public static $purchasesReturn = array();
    public static $expensesReturn = array();
    public static $visitsByFrom = array();
    public static $ordersByFrom = array();
    public static $totalSalesByFrom = array();
    public static $purchasesByFrom = array();
    public static $expensesByFrom = array();
    public static $calls = array();

    public static function getVisits($unique, $dateFrom, $dateTo, $granularity)
    {
        self::recordCall('getVisits', array($unique, $dateFrom, $dateTo, $granularity));

        if (isset(self::$visitsByFrom[$dateFrom])) {
            return self::$visitsByFrom[$dateFrom];
        }

        return self::$visitsReturn;
    }

    public static function getOrders($dateFrom, $dateTo, $granularity)
    {
        self::recordCall('getOrders', array($dateFrom, $dateTo, $granularity));

        if (isset(self::$ordersByFrom[$dateFrom])) {
            return self::$ordersByFrom[$dateFrom];
        }

        return self::$ordersReturn;
    }

    public static function getTotalSales($dateFrom, $dateTo, $granularity)
    {
        self::recordCall('getTotalSales', array($dateFrom, $dateTo, $granularity));

        if (isset(self::$totalSalesByFrom[$dateFrom])) {
            return self::$totalSalesByFrom[$dateFrom];
        }

        return self::$totalSalesReturn;
    }

    public static function getPurchases($dateFrom, $dateTo, $granularity)
    {
        self::recordCall('getPurchases', array($dateFrom, $dateTo, $granularity));

        if (isset(self::$purchasesByFrom[$dateFrom])) {
            return self::$purchasesByFrom[$dateFrom];
        }

        return self::$purchasesReturn;
    }

    public static function getExpenses($dateFrom, $dateTo, $granularity)
    {
        self::recordCall('getExpenses', array($dateFrom, $dateTo, $granularity));

        if (isset(self::$expensesByFrom[$dateFrom])) {
            return self::$expensesByFrom[$dateFrom];
        }

        return self::$expensesReturn;
    }

    private static function recordCall($method, array $args)
    {
        self::$calls[] = array('method' => $method, 'args' => $args);
    }

    public static function resetStubState()
    {
        self::$visitsReturn = array();
        self::$ordersReturn = array();
        self::$totalSalesReturn = array();
        self::$purchasesReturn = array();
        self::$expensesReturn = array();
        self::$visitsByFrom = array();
        self::$ordersByFrom = array();
        self::$totalSalesByFrom = array();
        self::$purchasesByFrom = array();
        self::$expensesByFrom = array();
        self::$calls = array();
    }
}

class Db
{
    /** @var Db */
    private static $instance;

    public static $executeSResult = array();
    public static $getValueResult = 0;
    public static $lastSql;

    public static function getInstance($slave = false)
    {
        if (!self::$instance) {
            self::$instance = new self();
        }

        return self::$instance;
    }

    public function executeS($sql)
    {
        self::$lastSql = $sql;

        return self::$executeSResult;
    }

    public function getValue($sql)
    {
        self::$lastSql = $sql;

        return self::$getValueResult;
    }

    public static function resetStubState()
    {
        self::$instance = null;
        self::$executeSResult = array();
        self::$getValueResult = 0;
        self::$lastSql = null;
    }
}

function resetAllPrestaShopStubs()
{
    Configuration::resetStubState();
    AdminStatsController::resetStubState();
    Db::resetStubState();
    Context::resetStubState();
    Shop::resetStubState();
    Module::resetStubState();
    ControllerStub::$registeredJsPaths = array();
}
