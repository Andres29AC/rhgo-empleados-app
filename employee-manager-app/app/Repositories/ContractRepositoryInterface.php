<?php

namespace App\Repositories;

interface ContractRepositoryInterface
{
    public function all(array $filters = [], $perPage = 10);
}
