<?php

namespace App\Repositories;

interface EmployeeRepositoryInterface
{
    /**
     * Get all active (non-trashed) employees matching the given filters.
     *
     * @param  array  $filters
     * @param  int  $perPage
     * @return \Illuminate\Pagination\LengthAwarePaginator
     */
    public function all(array $filters = [], $perPage = 10);

    /**
     * Get all active employees matching the given filters WITHOUT pagination (for export).
     *
     * @param  array  $filters
     * @return \Illuminate\Database\Eloquent\Collection
     */
    public function export(array $filters = []);

    /**
     * Find a specific employee by ID.
     *
     * @param  int  $id
     * @return \App\Models\Employee|null
     */
    public function find($id);

    /**
     * Create a new employee record along with their initial contract.
     *
     * @param  array  $data
     * @return \App\Models\Employee
     */
    public function create(array $data);

    /**
     * Update an existing employee record.
     *
     * @param  int  $id
     * @param  array  $data
     * @return \App\Models\Employee|null
     */
    public function update($id, array $data);

    /**
     * Soft delete an employee record.
     *
     * @param  int  $id
     * @return bool
     */
    public function delete($id);

    /**
     * Toggle the active status (baja lógica) of an employee.
     *
     * @param  int  $id
     * @return \App\Models\Employee|null
     */
    public function changeStatus($id);

    /**
     * Renew the contract of an employee (deactivates older active contract and inserts new one).
     *
     * @param  int  $id
     * @param  array  $contractData
     * @return \App\Models\Contract
     */
    public function renewContract($id, array $contractData);
}
