<script>
    $(function () {
        let currentPage = 1;
        loadEmployees();

        $('#perPageSelect').on('change', function () {
            currentPage = 1;
            loadEmployees();
        });

        function loadEmployees(page) {
            if (page) currentPage = page;
            $('#loadingSpinner').removeClass('d-none');
            $('#noDataAlert').addClass('d-none');
            $('#paginationContainer').addClass('d-none');
            $('#employeesTable tbody').empty();

            const filters = $('#filterForm').serialize();
            const perPage = $('#perPageSelect').val() || 10;

            $.ajax({
                url: "{{ route('employees.index') }}",
                type: 'GET',
                data: filters + '&page=' + currentPage + '&per_page=' + perPage,
                success: function (response) {
                    $('#loadingSpinner').addClass('d-none');
                    if (!response.data || response.data.length === 0) {
                        $('#noDataAlert').removeClass('d-none');
                        return;
                    }

                    response.data.forEach(function (emp) {
                        const row = `
                            <tr>
                                <td>${emp.full_name}</td>
                                <td><code class="text-secondary font-weight-bold">${emp.dni}</code></td>
                                <td><a href="mailto:${emp.email}" class="text-muted">${emp.email}</a></td>
                                <td><span class="font-weight-bold">${emp.area}</span><br><small class="text-muted">${emp.cargo}</small></td>
                                <td><i class="fas fa-map-marker-alt text-danger mr-1"></i> ${emp.local}</td>
                                <td>${emp.formatted_start_date}</td>
                                <td><span class="text-secondary">${emp.contract_type}</span></td>
                                <td id="status-badge-container-${emp.id}">${emp.status_badge}</td>
                                <td class="text-center">
                                    <button class="btn btn-sm btn-outline-primary btn-actions-modal" data-id="${emp.id}" data-name="${emp.full_name}" data-activo="${emp.activo ? '1' : '0'}" title="{{ __('Actions') }}">
                                        <i class="fas fa-ellipsis-v"></i>
                                    </button>
                                </td>
                            </tr>
                        `;
                        $('#employeesTable tbody').append(row);
                    });

                    renderPagination(response);
                },
                error: function () {
                    $('#loadingSpinner').addClass('d-none');
                    Swal.fire({
                        icon: 'error',
                        title: "{{ __('Error') }}",
                        text: 'No se pudo obtener el listado de empleados.'
                    });
                }
            });
        }

        function renderPagination(response) {
            const { current_page, last_page, from, to, total } = response;

            $('#paginationInfo').text(`{{ __('Showing') }} ${from || 0} - ${to || 0} {{ __('of') }} ${total} {{ __('records') }}`);

            let links = '';

            // Botón Anterior
            links += `<li class="page-item ${current_page === 1 ? 'disabled' : ''}">
                        <a class="page-link" href="#" data-page="${current_page - 1}" style="border-radius: 8px 0 0 8px;">
                            <i class="fas fa-chevron-left"></i>
                        </a>
                      </li>`;

            let startPage = Math.max(1, current_page - 2);
            let endPage = Math.min(last_page, current_page + 2);

            if (startPage > 1) {
                links += `<li class="page-item"><a class="page-link" href="#" data-page="1">1</a></li>`;
                if (startPage > 2) {
                    links += `<li class="page-item disabled"><span class="page-link">...</span></li>`;
                }
            }

            for (let i = startPage; i <= endPage; i++) {
                links += `<li class="page-item ${i === current_page ? 'active' : ''}">
                            <a class="page-link" href="#" data-page="${i}">${i}</a>
                          </li>`;
            }

            if (endPage < last_page) {
                if (endPage < last_page - 1) {
                    links += `<li class="page-item disabled"><span class="page-link">...</span></li>`;
                }
                links += `<li class="page-item"><a class="page-link" href="#" data-page="${last_page}">${last_page}</a></li>`;
            }

            // Botón Siguiente
            links += `<li class="page-item ${current_page === last_page ? 'disabled' : ''}">
                        <a class="page-link" href="#" data-page="${current_page + 1}" style="border-radius: 0 8px 8px 0;">
                            <i class="fas fa-chevron-right"></i>
                        </a>
                      </li>`;

            $('#paginationLinks').html(links);
            $('#paginationContainer').removeClass('d-none');
        }

        $(document).on('click', '#paginationLinks .page-link', function (e) {
            e.preventDefault();
            const page = $(this).data('page');
            if (page && page !== currentPage) {
                loadEmployees(page);
            }
        });

        $('#filterSearch').on('keyup', debounce(function() { currentPage = 1; loadEmployees(); }, 300));
        $('#filterArea, #filterCargo, #filterLocal, #filterStartDate, #filterEndDate').on('change', function() { currentPage = 1; loadEmployees(); });

        $('#btnClearFilters').on('click', function () {
            $('#filterForm')[0].reset();
            currentPage = 1;
            loadEmployees();
        });

        function debounce(func, wait) {
            let timeout;
            return function (...args) {
                clearTimeout(timeout);
                timeout = setTimeout(() => func.apply(this, args), wait);
            };
        }

        $('#dni').on('input', function () {
            this.value = this.value.replace(/[^0-9]/g, ''); // Remover cualquier caracter no numérico
        });

        const employeeValidator = $('#employeeForm').validate({
            rules: {
                nombres: {
                    required: true,
                    maxlength: 100
                },
                apellidos: {
                    required: true,
                    maxlength: 100
                },
                dni: {
                    required: true,
                    digits: true,
                    minlength: 8,
                    maxlength: 8
                },
                fecha_nacimiento: {
                    required: true,
                    date: true
                },
                email: {
                    required: true,
                    email: true,
                    maxlength: 100
                },
                area_id: {
                    required: true
                },
                cargo_id: {
                    required: true
                },
                local_id: {
                    required: true
                },
                fecha_inicio: {
                    required: true,
                    date: true
                },
                fecha_fin: {
                    date: true
                },
                tipo_contrato: {
                    required: true
                }
            },
            messages: {
                dni: {
                    digits: "{{ __('The DNI must contain only numbers.') }}",
                    minlength: "{{ __('The DNI must be exactly 8 digits.') }}",
                    maxlength: "{{ __('The DNI must be exactly 8 digits.') }}"
                }
            },
            highlight: function (element) {
                $(element).addClass('is-invalid').removeClass('is-valid');
            },
            unhighlight: function (element) {
                $(element).removeClass('is-invalid').addClass('is-valid');
            },
            errorPlacement: function (error, element) {
                const errorContainer = $(`#error-${element.attr('name')}`);
                if (errorContainer.length) {
                    errorContainer.text(error.text());
                    element.addClass('is-invalid');
                } else {
                    error.insertAfter(element);
                }
            },
            submitHandler: function (form) {
                saveEmployee();
            }
        });

        function clearValidationErrors() {
            if (employeeValidator) {
                employeeValidator.resetForm();
            }
            $('.temp-inactive').remove(); // Remover opciones inactivas temporales
            $('.form-control, .custom-select').removeClass('is-invalid').removeClass('is-valid');
            $('.invalid-feedback').text('');
        }

        $('#employeeModal').on('show.bs.modal', function () {
            $('#employeeTab a[href="#personal"]').tab('show');
        });

        $('#btnCreateEmployee').on('click', function () {
            clearValidationErrors();
            $('#employeeForm')[0].reset();
            $('#employeeId').val('');
            // Los campos de contrato se habilitan para creación
            $('#fecha_inicio').prop('readonly', false);
            $('#fecha_fin').prop('readonly', false);
            $('#tipo_contrato').prop('disabled', false);
            
            $('#activo').prop('checked', true).closest('.custom-switch').show();
            $('#modalActionText').text("{{ __('Register Employee') }}");
            $('#employeeModal').modal('show');
        });

        $(document).on('click', '.btn-edit', function () {
            clearValidationErrors();
            const id = $(this).data('id');

            $.ajax({
                url: `/employees/${id}`,
                type: 'GET',
                success: function (emp) {
                    $('#employeeId').val(emp.id);
                    $('#nombres').val(emp.nombres);
                    $('#apellidos').val(emp.apellidos);
                    $('#dni').val(emp.dni);
                    $('#email').val(emp.email);
                    $('#fecha_nacimiento').val(emp.fecha_nacimiento);
                    // Asegurar que si el empleado tiene un catálogo inactivo asignado, aparezca en el dropdown de edición
                    if ($(`#area_id option[value="${emp.area_id}"]`).length === 0 && emp.area) {
                        $('#area_id').append(new Option(emp.area + ' (Inactivo)', emp.area_id));
                        $(`#area_id option[value="${emp.area_id}"]`).addClass('temp-inactive');
                    }
                    $('#area_id').val(emp.area_id);

                    if ($(`#cargo_id option[value="${emp.cargo_id}"]`).length === 0 && emp.cargo) {
                        $('#cargo_id').append(new Option(emp.cargo + ' (Inactivo)', emp.cargo_id));
                        $(`#cargo_id option[value="${emp.cargo_id}"]`).addClass('temp-inactive');
                    }
                    $('#cargo_id').val(emp.cargo_id);

                    if ($(`#local_id option[value="${emp.local_id}"]`).length === 0 && emp.local) {
                        $('#local_id').append(new Option(emp.local + ' (Inactivo)', emp.local_id));
                        $(`#local_id option[value="${emp.local_id}"]`).addClass('temp-inactive');
                    }
                    $('#local_id').val(emp.local_id);
                    
                    // Llenar contrato actual (se edita en el mismo formulario)
                    $('#fecha_inicio').val(emp.fecha_inicio).prop('readonly', false);
                    $('#fecha_fin').val(emp.fecha_fin).prop('readonly', false);
                    $('#tipo_contrato').val(emp.tipo_contrato).prop('disabled', false);
                    
                    $('#activo').prop('checked', emp.activo).closest('.custom-switch').show();
                    $('#modalActionText').text("{{ __('Edit Employee') }}");
                    $('#actionsModal').modal('hide');
                    $('#employeeModal').modal('show');
                },
                error: function () {
                    Swal.fire({
                        icon: 'error',
                        title: "{{ __('Error') }}",
                        text: 'No se pudieron recuperar los datos del empleado.'
                    });
                }
            });
        });

        function saveEmployee() {
            const id = $('#employeeId').val();
            const isEdit = id !== '';
            const url = isEdit ? `/employees/${id}` : "{{ route('employees.store') }}";
            const method = isEdit ? 'PUT' : 'POST';

            // Para que serialize incluya los selects deshabilitados si hubiera
            const formData = $('#employeeForm').serialize();

            $.ajax({
                url: url,
                type: method,
                data: formData,
                success: function (response) {
                    $('#employeeModal').modal('hide');
                    
                    const Toast = Swal.mixin({
                        toast: true,
                        position: 'top-end',
                        showConfirmButton: false,
                        timer: 3000,
                        timerProgressBar: true
                    });

                    Toast.fire({
                        icon: 'success',
                        title: response.message
                    });

                    loadEmployees();
                },
                error: function (xhr) {
                    if (xhr.status === 422) {
                        const errors = xhr.responseJSON.errors;
                        let firstInvalidField = null;
                        
                        for (const key in errors) {
                            const field = $(`#${key}`);
                            field.addClass('is-invalid');
                            $(`#error-${key}`).text(errors[key][0]);
                            if (!firstInvalidField) {
                                firstInvalidField = field;
                            }
                        }
                        
                        if (firstInvalidField) {
                            const tabPane = firstInvalidField.closest('.tab-pane');
                            if (tabPane.length) {
                                const tabId = tabPane.attr('id');
                                $(`#employeeTab a[href="#${tabId}"]`).tab('show');
                            }
                            firstInvalidField.focus();
                        }
                    } else {
                        Swal.fire({
                            icon: 'error',
                            title: "{{ __('Error') }}",
                            text: 'Ocurrió un error al procesar la solicitud.'
                        });
                    }
                }
            });
        }

        $(document).on('click', '.btn-actions-modal', function () {
            const id = $(this).data('id');
            const name = $(this).data('name');
            const activo = $(this).data('activo');

            $('#actionsEmployeeName').text(name);
            $('#actionSwitchStatus').prop('checked', activo == 1).data('id', id);

            $('#actionBtnDetail').data('id', id);
            $('#actionBtnEdit').data('id', id);
            $('#actionBtnDelete').data('id', id);

            $('#actionsModal').modal('show');
        });

        $(document).on('change', '#actionSwitchStatus', function () {
            const id = $(this).data('id');
            const checkbox = $(this);

            $.ajax({
                url: `/employees/${id}/status`,
                type: 'PATCH',
                success: function (response) {
                    const container = $(`#status-badge-container-${id}`);
                    const badge = response.employee.activo 
                        ? `<span class="badge badge-success px-3 py-1 font-weight-bold" style="border-radius: 30px; letter-spacing: 0.5px;">{{ __('Active') }}</span>`
                        : `<span class="badge badge-secondary px-3 py-1 font-weight-bold" style="border-radius: 30px; letter-spacing: 0.5px;">{{ __('Inactive') }}</span>`;
                    container.html(badge);

                    const Toast = Swal.mixin({
                        toast: true,
                        position: 'top-end',
                        showConfirmButton: false,
                        timer: 2000
                    });

                    Toast.fire({
                        icon: 'success',
                        title: response.message
                    });
                    loadEmployees();
                },
                error: function () {
                    checkbox.prop('checked', !checkbox.is(':checked'));
                    Swal.fire({
                        icon: 'error',
                        title: "{{ __('Error') }}",
                        text: 'No se pudo cambiar el estado del empleado.'
                    });
                }
            });
        });

        $(document).on('click', '.btn-detail, #actionBtnDetail', function (e) {
            e.preventDefault();
            
            // Remove focus to prevent ARIA console warning when actionsModal is hidden
            if (document.activeElement) {
                document.activeElement.blur();
            }

            const id = $(this).data('id') || $(this).attr('data-id');
            console.log("Details button clicked. Employee ID:", id);

            if (!id) {
                Swal.fire({
                    icon: 'warning',
                    title: 'Atención',
                    text: 'No se pudo identificar el ID del empleado.'
                });
                return;
            }

            $('#actionsModal').modal('hide');

            $('#detailLoadingSpinner').removeClass('d-none').addClass('d-flex');
            $('#detailDataContainer').addClass('d-none');
            $('#detailContractCard').addClass('d-none');
            $('#detailNoContractAlert').addClass('d-none');
            $('#detailProgressCol').addClass('d-none');
            $('#detailTab a[href="#detail-personal-pane"]').tab('show');

            // Open the detail modal after actionsModal completes its transition
            setTimeout(function() {
                $('#employeeDetailModal').modal('show');
            }, 300);

            $.ajax({
                url: `/employees/${id}/detail`,
                type: 'GET',
                dataType: 'json',
                success: function (data) {
                    $('#detailAvatar').text(data.initials);
                    $('#detailFullName').text(data.full_name);
                    $('#detailDni').text(data.dni);
                    $('#detailBirthDate').text(data.fecha_nacimiento);
                    $('#detailEmail').text(data.email);
                    
                    $('#detailArea').text(data.area);
                    $('#detailCargo').text(data.cargo);
                    $('#detailLocal').text(data.local);
                    
                    $('#detailStatusText').text(data.activo_text);
                    if (data.activo) {
                        $('#detailStatusText').removeClass('text-secondary').addClass('text-success');
                        $('#detailStatusBadge').text('Activo').removeClass('badge-secondary').addClass('badge-success');
                    } else {
                        $('#detailStatusText').removeClass('text-success').addClass('text-secondary');
                        $('#detailStatusBadge').text('Inactivo').removeClass('badge-success').addClass('badge-secondary');
                    }

                    if (data.active_contract) {
                        $('#detailContractBadge').text(data.active_contract.tipo_contrato).show();
                        $('#detailStartDate').text(data.active_contract.fecha_inicio);
                        $('#detailEndDate').text(data.active_contract.fecha_fin);
                        $('#detailContractAge').text(data.active_contract.antiguedad);

                        if (data.active_contract.remaining_str) {
                            $('#detailRemainingBadge').text(`${data.active_contract.remaining_str} (${data.active_contract.percentage}%)`);
                            if (data.active_contract.is_near_expiration) {
                                $('#detailRemainingBadge').removeClass('badge-primary').addClass('badge-warning text-dark');
                            } else {
                                $('#detailRemainingBadge').removeClass('badge-warning text-dark').addClass('badge-primary');
                            }
                            $('#detailProgressCol').removeClass('d-none');
                        } else {
                            $('#detailProgressCol').addClass('d-none');
                        }
                        
                        $('#detailContractCard').removeClass('d-none');
                        $('#detailNoContractAlert').addClass('d-none');
                    } else {
                        $('#detailContractBadge').text('Sin Contrato').show();
                        $('#detailContractCard').addClass('d-none');
                        $('#detailNoContractAlert').removeClass('d-none');
                    }

                    $('#detailLoadingSpinner').addClass('d-none').removeClass('d-flex');
                    $('#detailDataContainer').removeClass('d-none');
                },
                error: function (xhr, status, error) {
                    console.error("AJAX Error loading employee details:", error);
                    setTimeout(function() {
                        $('#employeeDetailModal').modal('hide');
                        Swal.fire({
                            icon: 'error',
                            title: 'Error',
                            text: 'No se pudo cargar la información del empleado.'
                        });
                    }, 400);
                }
            });
        });

        $('#btnActiveSummary').on('click', function () {
            $('#summaryResultsContainer').addClass('d-none');
            $('#summaryLoadingSpinner').addClass('d-none').removeClass('d-flex');
            $('#summaryPlaceholder').removeClass('d-none').addClass('d-flex');
            $('#summaryCutOffDate').val(new Date().toISOString().substring(0, 10));
            $('#summaryTable tbody').empty();
            $('#activeSummaryModal').modal('show');
        });

        $('#btnGenerateSummary').on('click', function () {
            const cutOffDate = $('#summaryCutOffDate').val();
            if (!cutOffDate) return;

            $('#summaryResultsContainer').addClass('d-none');
            $('#summaryPlaceholder').addClass('d-none').removeClass('d-flex');
            $('#summaryLoadingSpinner').removeClass('d-none').addClass('d-flex');
            $('#summaryTable tbody').empty();

            $.ajax({
                url: "{{ route('employees.summary') }}",
                type: 'GET',
                data: { date: cutOffDate },
                success: function (response) {
                    $('#summaryLoadingSpinner').addClass('d-none').removeClass('d-flex');
                    $('#summaryPlaceholder').addClass('d-none').removeClass('d-flex');
                    $('#summaryResultsContainer').removeClass('d-none');

                    if (response.length === 0) {
                        $('#summaryTable tbody').append(`
                            <tr>
                                <td colspan="2" class="text-center py-3 text-muted">No había empleados activos en esa fecha.</td>
                            </tr>
                        `);
                        return;
                    }

                    response.forEach(function (row) {
                        $('#summaryTable tbody').append(`
                            <tr>
                                <td class="py-2 px-3">${row.area_nombre}</td>
                                <td class="py-2 px-3 text-center font-weight-bold text-primary">${row.total}</td>
                            </tr>
                        `);
                    });
                },
                error: function () {
                    $('#summaryLoadingSpinner').addClass('d-none').removeClass('d-flex');
                    $('#summaryPlaceholder').removeClass('d-none').addClass('d-flex');
                    Swal.fire({
                        icon: 'error',
                        title: 'Error',
                        text: 'No se pudo procesar el resumen de activos.'
                    });
                }
            });
        });

        $(document).on('click', '.btn-delete, #actionBtnDelete', function () {
            const id = $(this).data('id');
            $('#actionsModal').modal('hide');

            Swal.fire({
                title: "{{ __('Are you sure?') }}",
                text: "{{ __('This action will send the employee to the Recycle Bin.') }}",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#d33',
                cancelButtonColor: '#3085d6',
                confirmButtonText: "{{ __('Yes, delete it!') }}",
                cancelButtonText: "{{ __('Cancel') }}"
            }).then((result) => {
                if (result.isConfirmed) {
                    $.ajax({
                        url: `/employees/${id}`,
                        type: 'DELETE',
                        success: function (response) {
                            Swal.fire('Eliminado', response.message, 'success');
                            loadEmployees();
                        },
                        error: function () {
                            Swal.fire({
                                icon: 'error',
                                title: "{{ __('Error') }}",
                                text: 'No se pudo eliminar al empleado.'
                            });
                        }
                    });
                }
            });
        });

        $('#filterCollapse').on('show.bs.collapse', function () {
            $('#filterCollapseIcon').css('transform', 'rotate(180deg)');
        });
        $('#filterCollapse').on('hide.bs.collapse', function () {
            $('#filterCollapseIcon').css('transform', 'rotate(0deg)');
        });

        $('#btnExportCsv').on('click', function() {
            const formData = $('#filterForm').serialize();
            window.location.href = '{{ route("employees.export") }}?' + formData;
        });
    });
</script>
