<?php

namespace App\Events;

use App\Models\ActivityReport;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class ActivityReportSubmitted {

    use Dispatchable, SerializesModels;

    public function __construct(
        public ActivityReport $report
    ) {}
}
