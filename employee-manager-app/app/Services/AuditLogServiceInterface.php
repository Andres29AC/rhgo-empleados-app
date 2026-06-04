<?php

namespace App\Services;

interface AuditLogServiceInterface
{
    /**
     * Get paginated audit logs.
     *
     * @param int $perPage
     * @return \Illuminate\Contracts\Pagination\LengthAwarePaginator
     */
    public function getPaginatedLogs($perPage = 15);

    /**
     * Clear all audit logs.
     *
     * @return void
     */
    public function clearLogs();
}
