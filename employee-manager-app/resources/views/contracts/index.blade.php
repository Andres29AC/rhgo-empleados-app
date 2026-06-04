@extends('layouts.app')

@section('content')
<div class="container-fluid px-md-5">
    <div class="row">
        <!-- Encabezado -->
        <div class="col-12 mb-4">
            <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center bg-white p-4 shadow-sm" style="border-radius: 16px;">
                <div>
                    <h2 class="font-weight-bold text-dark mb-1"><i class="fas fa-file-signature text-primary mr-2"></i>{{ __('Contracts List') }}</h2>
                    <p class="text-muted mb-0">{{ __('View and filter company contracts.') }}</p>
                </div>
                <div class="mt-3 mt-md-0">
                    <a href="{{ route('employees.index') }}" class="btn btn-outline-primary shadow-sm">
                        <i class="fas fa-arrow-left mr-2"></i>{{ __('Back to Employees') }}
                    </a>
                </div>
            </div>
        </div>

        <!-- Filtros de Búsqueda -->
        <div class="col-12 mb-4">
            <div class="card border-0 shadow-sm" style="border-radius: 16px;">
                <div class="card-header border-0 bg-white pt-3 pb-3" style="cursor: pointer; border-radius: 16px;" data-toggle="collapse" data-target="#filterCollapse" aria-expanded="true" aria-controls="filterCollapse">
                    <div class="d-flex justify-content-between align-items-center">
                        <h5 class="font-weight-bold text-secondary mb-0">
                            <i class="fas fa-filter mr-2"></i>{{ __('Filters') }}
                        </h5>
                        <i class="fas fa-chevron-down text-secondary" id="filterCollapseIcon" style="transition: transform 0.3s ease; transform: rotate(180deg);"></i>
                    </div>
                </div>
                <div id="filterCollapse" class="collapse show">
                    <div class="card-body pt-0">
                        <form id="filterForm">
                            <div class="row align-items-end">
                                <div class="col-md-4 form-group mb-3">
                                    <label for="filterSearch" class="font-weight-bold text-secondary">{{ __('Search Employee') }}</label>
                                    <div class="input-group">
                                        <div class="input-group-prepend">
                                            <span class="input-group-text bg-light border-right-0"><i class="fas fa-search text-muted"></i></span>
                                        </div>
                                        <input type="text" class="form-control bg-light border-left-0" id="filterSearch" name="search" placeholder="{{ __('Search by First Name, Last Name or DNI...') }}">
                                    </div>
                                </div>

                                <div class="col-md-4 form-group mb-3">
                                    <label for="filterType" class="font-weight-bold text-secondary">{{ __('Contract Type') }}</label>
                                    <select class="form-control custom-select bg-light" id="filterType" name="tipo_contrato">
                                        <option value="">{{ __('All Types') }}</option>
                                        <option value="Indefinite">{{ __('Indefinite') }}</option>
                                        <option value="Temporal">{{ __('Temporal') }}</option>
                                        <option value="By Project">{{ __('By Project') }}</option>
                                        <option value="Part Time">{{ __('Part Time') }}</option>
                                    </select>
                                </div>

                                <div class="col-md-4 form-group mb-3">
                                    <label for="filterStatus" class="font-weight-bold text-secondary">{{ __('Contract Status') }}</label>
                                    <select class="form-control custom-select bg-light" id="filterStatus" name="status">
                                        <option value="">{{ __('All Statuses') }}</option>
                                        <option value="active">{{ __('Current') }}</option>
                                        <option value="inactive">{{ __('Expired / Inactive') }}</option>
                                    </select>
                                </div>
                            </div>
                            <div class="row align-items-end">
                                <div class="col-md-4 form-group mb-md-0">
                                    <label for="filterStartDate" class="font-weight-bold text-secondary"><i class="fas fa-calendar-alt mr-1 text-primary"></i>{{ __('Date From') }}</label>
                                    <input type="date" class="form-control bg-light" id="filterStartDate" name="start_date">
                                </div>
                                <div class="col-md-4 form-group mb-md-0">
                                    <label for="filterEndDate" class="font-weight-bold text-secondary"><i class="fas fa-calendar-alt mr-1 text-primary"></i>{{ __('Date To') }}</label>
                                    <input type="date" class="form-control bg-light" id="filterEndDate" name="end_date">
                                </div>
                                <div class="col-md-4 mb-0">
                                    <button type="button" class="btn btn-outline-secondary w-100" id="btnClearFilters" style="height: 44px;">
                                        <i class="fas fa-undo mr-2"></i>{{ __('Reset') }}
                                    </button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>

        <!-- Tabla de Resultados -->
        <div class="col-12">
            <div class="card border-0 shadow-sm p-4" style="border-radius: 16px;">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0" id="contractsTable">
                        <thead>
                            <tr>
                                <th>{{ __('Employee') }}</th>
                                <th>{{ __('DNI') }}</th>
                                <th>{{ __('Contract Type') }}</th>
                                <th>{{ __('Start Date') }}</th>
                                <th>{{ __('End Date') }}</th>
                                <th>{{ __('Status') }}</th>
                                <th class="text-center">{{ __('Actions') }}</th>
                            </tr>
                        </thead>
                        <tbody>
                            <!-- Se carga mediante AJAX -->
                        </tbody>
                    </table>
                </div>

                <!-- Spinner de Carga -->
                <div id="loadingSpinner" class="text-center my-5">
                    <div class="spinner-border text-primary" role="status" style="width: 3rem; height: 3rem;">
                        <span class="sr-only">{{ __('Loading...') }}</span>
                    </div>
                </div>

                <!-- Alerta Sin Datos -->
                <div id="noDataAlert" class="alert alert-info text-center py-4 d-none" style="border-radius: 12px;">
                    <i class="fas fa-info-circle mr-2"></i>{{ __('No contracts registered.') }}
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
                        <nav aria-label="Contracts pagination">
                            <ul class="pagination pagination-sm mb-0" id="paginationLinks"></ul>
                        </nav>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>



<style>
.timeline {
    position: relative;
    padding-left: 30px;
    margin-top: 10px;
}
.timeline::before {
    content: '';
    position: absolute;
    left: 9px;
    top: 5px;
    bottom: 5px;
    width: 2px;
    background: #cbd5e1;
}
.timeline-item {
    position: relative;
    margin-bottom: 20px;
}
.timeline-item::before {
    content: '';
    position: absolute;
    left: -26px;
    top: 5px;
    width: 10px;
    height: 10px;
    border-radius: 50%;
    background: #94a3b8;
    border: 2px solid #fff;
    box-shadow: 0 0 0 2px #cbd5e1;
    transition: all 0.3s ease;
}
.timeline-item.active::before {
    background: #10b981;
    box-shadow: 0 0 0 2px #a7f3d0;
}
.timeline-item-title {
    font-weight: 600;
    font-size: 0.9rem;
    color: #1e293b;
    margin-bottom: 2px;
}
.timeline-item-date {
    font-size: 0.78rem;
    color: #64748b;
}
</style>

@endsection

@section('scripts')
<script>
    $(function () {
        let currentPage = 1;
        loadContracts();

        $('#perPageSelect').on('change', function () {
            currentPage = 1;
            loadContracts();
        });

        // 1. CARGAR CONTRATOS VÍA AJAX
        function loadContracts(page) {
            if (page) currentPage = page;
            $('#loadingSpinner').removeClass('d-none');
            $('#noDataAlert').addClass('d-none');
            $('#paginationContainer').addClass('d-none');
            $('#contractsTable tbody').empty();

            const filters = $('#filterForm').serialize();
            const perPage = $('#perPageSelect').val() || 10;

            $.ajax({
                url: "{{ route('contracts.index') }}",
                type: 'GET',
                data: filters + '&page=' + currentPage + '&per_page=' + perPage,
                success: function (response) {
                    $('#loadingSpinner').addClass('d-none');
                    if (!response.data || response.data.length === 0) {
                        $('#noDataAlert').removeClass('d-none');
                        return;
                    }

                    response.data.forEach(function (c) {
                        const actionBtn = c.employee_id 
                            ? `<button class="btn btn-sm btn-outline-primary btn-employee-details" data-id="${c.employee_id}">
                                   <i class="fas fa-eye mr-1"></i>{{ __('View Employee') }}
                               </button>`
                            : `<button class="btn btn-sm btn-outline-secondary" disabled>{{ __('Not Available') }}</button>`;

                        const row = `
                            <tr>
                                <td>${c.employee_name}</td>
                                <td><code class="text-secondary font-weight-bold">${c.dni}</code></td>
                                <td><span class="font-weight-bold text-dark">${c.tipo_contrato}</span></td>
                                <td>${c.fecha_inicio}</td>
                                <td>${c.fecha_fin}</td>
                                <td>${c.status_badge}</td>
                                <td class="text-center">${actionBtn}</td>
                            </tr>
                        `;
                        $('#contractsTable tbody').append(row);
                    });

                    renderPagination(response);
                },
                error: function () {
                    $('#loadingSpinner').addClass('d-none');
                    Swal.fire({
                        icon: 'error',
                        title: "{{ __('Error') }}",
                        text: "{{ __('Could not load contracts list.') }}"
                    });
                }
            });
        }

        // RENDERIZAR PAGINACIÓN
        function renderPagination(response) {
            const { current_page, last_page, from, to, total } = response;
            const itemLabel = total === 1 ? "{{ __('contract') }}" : "{{ __('contracts') }}";
            $('#paginationInfo').text(`{{ __('Showing') }} ${from || 0} - ${to || 0} {{ __('of') }} ${total} ${itemLabel}`);

            let links = '';
            links += `<li class="page-item ${current_page === 1 ? 'disabled' : ''}">
                        <a class="page-link" href="#" data-page="${current_page - 1}" style="border-radius: 8px 0 0 8px;">
                            <i class="fas fa-chevron-left"></i>
                        </a>
                      </li>`;

            let startPage = Math.max(1, current_page - 2);
            let endPage = Math.min(last_page, current_page + 2);

            for (let i = startPage; i <= endPage; i++) {
                links += `<li class="page-item ${i === current_page ? 'active' : ''}">
                            <a class="page-link" href="#" data-page="${i}">${i}</a>
                          </li>`;
            }

            links += `<li class="page-item ${current_page === last_page ? 'disabled' : ''}">
                        <a class="page-link" href="#" data-page="${current_page + 1}" style="border-radius: 0 8px 8px 0;">
                            <i class="fas fa-chevron-right"></i>
                        </a>
                      </li>`;

            $('#paginationLinks').html(links);
            $('#paginationContainer').removeClass('d-none');
        }

        // Navegación
        $(document).on('click', '#paginationLinks .page-link', function (e) {
            e.preventDefault();
            const page = $(this).data('page');
            if (page && page !== currentPage) {
                loadContracts(page);
            }
        });

        // Búsqueda en tiempo real con debounce
        $('#filterSearch').on('keyup', debounce(function() { currentPage = 1; loadContracts(); }, 300));
        $('#filterType, #filterStatus, #filterStartDate, #filterEndDate').on('change', function() { currentPage = 1; loadContracts(); });

        $('#btnClearFilters').on('click', function () {
            $('#filterForm')[0].reset();
            currentPage = 1;
            loadContracts();
        });

        function debounce(func, wait) {
            let timeout;
            return function (...args) {
                clearTimeout(timeout);
                timeout = setTimeout(() => func.apply(this, args), wait);
            };
        }

        // Ver Detalles del Empleado desde la tabla de contratos (Redirección a la página)
        $(document).on('click', '.btn-employee-details', function () {
            const id = $(this).data('id');
            window.location.href = `/employees/${id}/detail`;
        });

        // Icono de filtros
        $('#filterCollapse').on('show.bs.collapse', function () {
            $('#filterCollapseIcon').css('transform', 'rotate(180deg)');
        });
        $('#filterCollapse').on('hide.bs.collapse', function () {
            $('#filterCollapseIcon').css('transform', 'rotate(0deg)');
        });
    });
</script>
@endsection
