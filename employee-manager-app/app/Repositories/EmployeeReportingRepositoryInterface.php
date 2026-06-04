<?php

namespace App\Repositories;

interface EmployeeReportingRepositoryInterface
{
    /**
     * Get the count of active employees at a specific cut-off date, grouped by area.
     *
     * @param  string  $cutOffDate
     * @return \Illuminate\Support\Collection
     */
    public function getActiveCountSummaryByArea($cutOffDate);
}
