<?php

namespace App\Repositories;

interface TrashableEmployeeRepositoryInterface
{
    /**
     * Get all soft-deleted (trashed) employees.
     *
     * @return \Illuminate\Database\Eloquent\Collection
     */
    public function getTrashed();

    /**
     * Restore a soft-deleted employee.
     *
     * @param  int  $id
     * @return bool
     */
    public function restore($id);

    /**
     * Permanently delete an employee record from the database.
     *
     * @param  int  $id
     * @return bool
     */
    public function forceDelete($id);
}
