<?php

namespace App\Contracts;

use App\Data\ErrorReportData;

interface ErrorReporterInterface
{
    public function report(ErrorReportData $report): void;
}
