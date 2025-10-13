<?php

namespace PatternsZone\Behavioral\TemplateMethod;

use PatternsZone\Behavioral\TemplateMethod\ReportTemplate\ReportDemo as BaseReportDemo;

/**
 * Демонстрационный класс для Template Method Pattern
 */
class ReportDemo
{
    public function demonstrateReports(): void
    {
        $demo = new BaseReportDemo();
        $demo->demonstrateReports();
    }
}
