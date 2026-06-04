@extends('layouts.app')

@section('content')
<div class="container-fluid px-md-5">
    <div class="row">
        <div class="col-12 mb-4">
            <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center bg-white p-4 shadow-sm" style="border-radius: 16px;">
                <div>
                    <h2 class="font-weight-bold text-dark mb-1">{{ __('Employees Management') }}</h2>
                    <p class="text-muted mb-0">{{ __('Register, search and manage company employees.') }}</p>
                </div>
                <div class="mt-3 mt-md-0 d-flex flex-wrap" style="gap: 8px;">
                    <button type="button" class="btn btn-primary shadow-sm" id="btnCreateEmployee">
                        <i class="fas fa-plus-circle mr-2"></i>{{ __('Register Employee') }}
                    </button>
                    <button type="button" class="btn btn-outline-info shadow-sm" id="btnActiveSummary">
                        <i class="fas fa-chart-pie mr-2"></i>{{ __('Active Employees Summary') }}
                    </button>
                    <button type="button" class="btn btn-outline-success shadow-sm" id="btnExportCsv">
                        <i class="fas fa-file-csv mr-2"></i>{{ __('Export CSV') }}
                    </button>
                </div>
            </div>
        </div>

        @include('employees.partials.filters')

        <!-- LISTADO DE EMPLEADOS -->
        <div class="col-12">
            <div class="card border-0 shadow-sm p-4">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0" id="employeesTable">
                        <thead>
                            <tr>
                                <th>{{ __('Name') }}</th>
                                <th>{{ __('DNI') }}</th>
                                <th>{{ __('Email') }}</th>
                                <th>{{ __('Area') }} / {{ __('Position') }}</th>
                                <th>{{ __('Location') }}</th>
                                <th>{{ __('Start Date') }}</th>
                                <th>{{ __('Contract Type') }}</th>
                                <th>{{ __('Status') }}</th>
                                <th class="text-center">{{ __('Actions') }}</th>
                            </tr>
                        </thead>
                        <tbody>
                            <!-- Las filas se cargarán dinámicamente vía AJAX -->
                        </tbody>
                    </table>
                </div>
                <div id="loadingSpinner" class="text-center my-5">
                    <div class="spinner-border text-primary" role="status" style="width: 3rem; height: 3rem;">
                        <span class="sr-only">Cargando...</span>
                    </div>
                </div>
                <div id="noDataAlert" class="alert alert-info text-center py-4 d-none" style="border-radius: 12px;">
                    <i class="fas fa-info-circle mr-2"></i>{{ __('No employees found.') }}
                </div>

                <!-- Paginación -->
                <div id="paginationContainer" class="d-none mt-3">
                    <div class="d-flex flex-wrap align-items-center justify-content-between">
                        <div class="d-flex align-items-center mb-2 mb-md-0">
                            <small class="text-muted mr-3" id="paginationInfo"></small>
                            <div class="d-flex align-items-center">
                                <small class="text-muted mr-2">{{ __('Per page') }}:</small>
                                <select id="perPageSelect" class="custom-select custom-select-sm" style="width: 70px; border-radius: 8px;">
                                    <option value="5">5</option>
                                    <option value="10" selected>10</option>
                                    <option value="25">25</option>
                                    <option value="50">50</option>
                                </select>
                            </div>
                        </div>
                        <nav aria-label="Employee pagination">
                            <ul class="pagination pagination-sm mb-0" id="paginationLinks"></ul>
                        </nav>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@include('employees.partials.modals')
@endsection

@section('scripts')
@include('employees.partials.scripts')
@endsection
