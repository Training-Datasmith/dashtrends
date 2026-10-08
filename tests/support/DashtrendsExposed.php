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

class DashtrendsExposed extends dashtrends
{
    public function exposeGetData($dateFrom, $dateTo)
    {
        return $this->getData($dateFrom, $dateTo);
    }

    public function exposeRefineData($dateFrom, $dateTo, array $grossData)
    {
        return $this->refineData($dateFrom, $dateTo, $grossData);
    }

    public function exposeAddupData(array $data)
    {
        return $this->addupData($data);
    }

    public function exposeCompareData(array $data1, array $data2)
    {
        return $this->compareData($data1, $data2);
    }

    public function exposeTranslateCompareData(array $normal, array $compare)
    {
        return $this->translateCompareData($normal, $compare);
    }

    public function exposeGetTotalSalesWithRefunds($dateFrom, $dateTo, $granularity = false)
    {
        return $this->getTotalSalesWithRefunds($dateFrom, $dateTo, $granularity);
    }

    public function exposeGetRefunds($dateFrom, $dateTo, $granularity = false)
    {
        return $this->getRefunds($dateFrom, $dateTo, $granularity);
    }

    public function exposeFormatRatioTrendValue($current, $previous)
    {
        return $this->formatRatioTrendValue($current, $previous);
    }

    public function exposeFormatConversionTrendValue($current, $previous)
    {
        return $this->formatConversionTrendValue($current, $previous);
    }

    public function setDashboardData(array $data)
    {
        $this->dashboard_data = $data;
    }

    public function setDashboardDataCompare($data)
    {
        $this->dashboard_data_compare = $data;
    }
}
