@extends('layouts.app')

@section('content')
<div class="container py-4">
    <div class="row">
        <div class="col-12 mb-4">
            <div class="d-flex justify-content-between align-items-center bg-white p-4 shadow-sm" style="border-radius: 16px;">
                <div>
                    <h2 class="font-weight-bold text-dark mb-1">{{ __('Recycle Bin') }}</h2>
                    <p class="text-muted mb-0">{{ __('View and restore deleted employees, or delete them permanently.') }}</p>
                </div>
                <div>
                    <a href="{{ route('employees.index') }}" class="btn btn-outline-primary shadow-sm">
                        <i class="fas fa-arrow-left mr-2"></i>{{ __('Back to Employees') }}
                    </a>
                </div>
            </div>
        </div>

        <div class="col-12">
            <div class="card border-0 shadow-sm p-4">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0" id="trashTable">
                        <thead>
                            <tr>
                                <th>{{ __('Name') }}</th>
                                <th>{{ __('DNI') }}</th>
                                <th>{{ __('Area') }}</th>
                                <th>{{ __('Position') }}</th>
                                <th>{{ __('Deleted At') }}</th>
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
                        <span class="sr-only">{{ __('Loading...') }}</span>
                    </div>
                </div>
                <div id="noDataAlert" class="alert alert-info text-center py-4 d-none" style="border-radius: 12px;">
                    <i class="fas fa-info-circle mr-2"></i>{{ __('No employees found in the trash.') }}
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
    $(function () {
        loadTrashedEmployees();

        // 1. CARGAR EMPLEADOS ELIMINADOS
        function loadTrashedEmployees() {
            $('#loadingSpinner').removeClass('d-none');
            $('#noDataAlert').addClass('d-none');
            $('#trashTable tbody').empty();

            $.ajax({
                url: "{{ route('employees.trash') }}",
                type: 'GET',
                success: function (data) {
                    $('#loadingSpinner').addClass('d-none');
                    if (data.length === 0) {
                        $('#noDataAlert').removeClass('d-none');
                        return;
                    }

                    data.forEach(function (emp) {
                        const row = `
                            <tr>
                                <td><span class="font-weight-bold text-dark">${emp.full_name}</span></td>
                                <td><code class="text-secondary font-weight-bold">${emp.dni}</code></td>
                                <td>${emp.area}</td>
                                <td>${emp.cargo}</td>
                                <td><span class="text-danger font-weight-bold">${emp.deleted_at}</span></td>
                                <td>
                                    <div class="d-flex align-items-center justify-content-center">
                                        <!-- Restaurar -->
                                        <button class="btn btn-outline-success btn-icon btn-restore mr-2" data-id="${emp.id}" title="{{ __('Restore') }}">
                                            <i class="fas fa-trash-restore"></i>
                                        </button>

                                        <!-- Eliminar Físicamente -->
                                        <button class="btn btn-outline-danger btn-icon btn-force-delete" data-id="${emp.id}" title="{{ __('Force Delete') }}">
                                            <i class="fas fa-times-circle"></i>
                                        </button>
                                    </div>
                                </td>
                            </tr>
                        `;
                        $('#trashTable tbody').append(row);
                    });
                },
                error: function () {
                    $('#loadingSpinner').addClass('d-none');
                    Swal.fire({
                        icon: 'error',
                        title: "{{ __('Error') }}",
                        text: "{{ __('Could not load recycle bin.') }}"
                    });
                }
            });
        }

        // 2. RESTAURAR REGISTRO
        $(document).on('click', '.btn-restore', function () {
            const id = $(this).data('id');

            $.ajax({
                url: `/employees/${id}/restore`,
                type: 'POST',
                success: function (response) {
                    Swal.fire({
                        icon: 'success',
                        title: "{{ __('Success') }}",
                        text: response.message,
                        timer: 2000,
                        showConfirmButton: false
                    });
                    loadTrashedEmployees();
                },
                error: function () {
                    Swal.fire({
                        icon: 'error',
                        title: "{{ __('Error') }}",
                        text: "{{ __('Could not restore employee.') }}"
                    });
                }
            });
        });

        // 3. ELIMINACIÓN PERMANENTE
        $(document).on('click', '.btn-force-delete', function () {
            const id = $(this).data('id');

            Swal.fire({
                title: "{{ __('Are you sure?') }}",
                text: "{{ __('This action cannot be undone!') }}",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#d33',
                cancelButtonColor: '#3085d6',
                confirmButtonText: "{{ __('Yes, force delete it!') }}",
                cancelButtonText: "{{ __('Cancel') }}"
            }).then((result) => {
                if (result.isConfirmed) {
                    $.ajax({
                        url: `/employees/${id}/force`,
                        type: 'DELETE',
                        success: function (response) {
                            Swal.fire(
                                "{{ __('Permanently Deleted') }}",
                                response.message,
                                'success'
                            );
                            loadTrashedEmployees();
                        },
                        error: function () {
                            Swal.fire({
                                icon: 'error',
                                title: "{{ __('Error') }}",
                                text: "{{ __('Could not permanently delete employee.') }}"
                            });
                        }
                    });
                }
            });
        });
    });
</script>
@endsection
