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
if (!isset($argc) || $argc < 2) {
    fwrite(STDERR, "Usage: php run-shuffled.php <seed>\n");
    exit(1);
}

$seed = (int) $argv[1];
mt_srand($seed);

require dirname(__FILE__) . '/phpunit-4.8.36.phar';
require dirname(__DIR__) . '/phpunit-bootstrap.php';

$tests = [];
foreach (glob(dirname(__FILE__) . '/Unit/*Test.php') as $file) {
    require_once $file;
    $className = basename($file, '.php');
    $reflection = new ReflectionClass($className);
    foreach ($reflection->getMethods(ReflectionMethod::IS_PUBLIC) as $method) {
        if (strpos($method->name, 'test') === 0) {
            $tests[] = [$className, $method->name];
        }
    }
}

srand($seed);
shuffle($tests);

fwrite(STDOUT, "shuffle seed: {$seed}\n");
foreach ($tests as $test) {
    fwrite(STDOUT, $test[0] . '::' . $test[1] . "\n");
}

$suite = new PHPUnit_Framework_TestSuite('ShuffledDashtrends');
foreach ($tests as $test) {
    $suite->addTest(
        PHPUnit_Framework_TestSuite::createTest(new ReflectionClass($test[0]), $test[1])
    );
}

$runner = new PHPUnit_TextUI_TestRunner();
$result = $runner->doRun($suite, [], true);

exit($result->wasSuccessful() ? 0 : 1);
