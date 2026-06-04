<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use App\Repositories\EmployeeRepositoryInterface;
use App\Repositories\EloquentEmployeeRepository;
use App\Repositories\TrashableEmployeeRepositoryInterface;
use App\Repositories\EmployeeReportingRepositoryInterface;
use App\Repositories\ContractRepositoryInterface;
use App\Repositories\EloquentContractRepository;
use App\Repositories\CatalogRepositoryInterface;
use App\Repositories\EloquentCatalogRepository;
use App\Services\AuditLogServiceInterface;
use App\Services\FileAuditLogReader;

class RepositoryServiceProvider extends ServiceProvider
{
    /**
     * Register services.
     *
     * @return void
     */
    public function register()
    {
        $this->app->singleton(
            EmployeeRepositoryInterface::class,
            EloquentEmployeeRepository::class
        );

        $this->app->singleton(
            TrashableEmployeeRepositoryInterface::class,
            EloquentEmployeeRepository::class
        );

        $this->app->singleton(
            EmployeeReportingRepositoryInterface::class,
            EloquentEmployeeRepository::class
        );

        $this->app->singleton(
            ContractRepositoryInterface::class,
            EloquentContractRepository::class
        );

        $this->app->singleton(
            CatalogRepositoryInterface::class,
            EloquentCatalogRepository::class
        );

        $this->app->singleton(
            AuditLogServiceInterface::class,
            FileAuditLogReader::class
        );
    }

    /**
     * Bootstrap services.
     *
     * @return void
     */
    public function boot()
    {
        //
    }
}
