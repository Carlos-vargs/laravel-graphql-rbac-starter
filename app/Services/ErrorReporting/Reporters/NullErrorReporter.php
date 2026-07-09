<?php

namespace App\Services\ErrorReporting\Reporters;

use App\Contracts\ErrorReporterInterface;
use App\Data\ErrorReportData;

class NullErrorReporter implements ErrorReporterInterface
{
    public function report(ErrorReportData $report): void
    {
        //
    }
}
