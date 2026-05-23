<script>
    $(function () {
        // Cargar lista de empleados al iniciar
        let currentPage = 1;
        loadEmployees();

        // Cambio de registros por página
        $('#perPageSelect').on('change', function () {
            currentPage = 1;
            loadEmployees();
        });

        // 1. OBTENER FILTROS Y CARGAR EMPLEADOS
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
                        // Generar iniciales para avatar
                        const initials = emp.full_name.split(' ').map(n => n[0]).join('').substring(0, 2);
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

                    // Renderizar paginación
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

        // RENDERIZAR CONTROLES DE PAGINACIÓN
        function renderPagination(response) {
            const { current_page, last_page, from, to, total } = response;

            // Info text
            $('#paginationInfo').text(`{{ __('Showing') }} ${from || 0} - ${to || 0} {{ __('of') }} ${total} {{ __('records') }}`);

            // Generar links de paginación
            let links = '';

            // Botón Anterior
            links += `<li class="page-item ${current_page === 1 ? 'disabled' : ''}">
                        <a class="page-link" href="#" data-page="${current_page - 1}" style="border-radius: 8px 0 0 8px;">
                            <i class="fas fa-chevron-left"></i>
                        </a>
                      </li>`;

            // Calcular rango de páginas a mostrar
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

        // Click en links de paginación
        $(document).on('click', '#paginationLinks .page-link', function (e) {
            e.preventDefault();
            const page = $(this).data('page');
            if (page && page !== currentPage) {
                loadEmployees(page);
            }
        });

        // Filtros en tiempo real
        $('#filterSearch').on('keyup', debounce(function() { currentPage = 1; loadEmployees(); }, 300));
        $('#filterArea, #filterCargo, #filterLocal, #filterStartDate, #filterEndDate').on('change', function() { currentPage = 1; loadEmployees(); });

        // Limpiar Filtros
        $('#btnClearFilters').on('click', function () {
            $('#filterForm')[0].reset();
            currentPage = 1;
            loadEmployees();
        });

        // Debounce para búsqueda
        function debounce(func, wait) {
            let timeout;
            return function (...args) {
                clearTimeout(timeout);
                timeout = setTimeout(() => func.apply(this, args), wait);
            };
        }

        // Modales
        
        // Botón Crear
        $('#btnCreateEmployee').on('click', function () {
            clearValidationErrors();
            $('#employeeForm')[0].reset();
            $('#employeeId').val('');
            $('#activo').prop('checked', true).closest('.custom-switch').show(); // Mostrar switch para nuevos
            $('#modalActionText').text("{{ __('Register Employee') }}");
            $('#employeeModal').modal('show');
        });

        // Editar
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
                    $('#area').val(emp.area);
                    $('#cargo').val(emp.cargo);
                    $('#local').val(emp.local);
                    $('#fecha_inicio').val(emp.fecha_inicio);
                    $('#fecha_fin').val(emp.fecha_fin);
                    $('#tipo_contrato').val(emp.tipo_contrato);
                    $('#activo').prop('checked', emp.activo).closest('.custom-switch').show();

                    $('#modalActionText').text("{{ __('Edit Employee') }}");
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



        // Guardar / Actualizar
        $('#employeeForm').on('submit', function (e) {
            e.preventDefault();
            clearValidationErrors();

            const id = $('#employeeId').val();
            const isEdit = id !== '';
            
            const url = isEdit ? `/employees/${id}` : "{{ route('employees.store') }}";
            const method = isEdit ? 'PUT' : 'POST';

            $.ajax({
                url: url,
                type: method,
                data: $(this).serialize(),
                success: function (response) {
                    $('#employeeModal').modal('hide');
                    
                    // Notificación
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
                        
                        // Switch active tab to the first field that failed validation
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
                            text: 'Ocurrió un error al intentar procesar la solicitud.'
                        });
                    }
                }
            });
        });

        // Cambiar estado
        $(document).on('change', '.status-toggle', function () {
            const id = $(this).data('id');
            const checkbox = $(this);

            $.ajax({
                url: `/employees/${id}/status`,
                type: 'PATCH',
                success: function (response) {
                    // Actualizar badge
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
                },
                error: function () {
                    // Revertir el checkbox si falló
                    checkbox.prop('checked', !checkbox.is(':checked'));
                    Swal.fire({
                        icon: 'error',
                        title: "{{ __('Error') }}",
                        text: 'No se pudo cambiar el estado del empleado.'
                    });
                }
            });
        });

        // Eliminar
        $(document).on('click', '.btn-delete', function () {
            const id = $(this).data('id');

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
                            Swal.fire(
                                'Eliminado',
                                response.message,
                                'success'
                            );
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

        // Limpiar errores del formulario
        function clearValidationErrors() {
            $('.form-control').removeClass('is-invalid');
            $('.invalid-feedback').text('');
        }

        // Restablecer la primera pestaña al abrir el modal
        $('#employeeModal').on('show.bs.modal', function () {
            $('#employeeTab a[href="#personal"]').tab('show');
        });

        // Abrir modal de acciones
        $(document).on('click', '.btn-actions-modal', function () {
            const id = $(this).data('id');
            const name = $(this).data('name');
            const activo = $(this).data('activo');

            // Setear nombre del empleado en el header
            $('#actionsEmployeeName').text(name);

            // Configurar switch de estado
            $('#actionSwitchStatus').prop('checked', activo == 1).data('id', id);

            // Configurar data-id en los botones del modal
            $('#actionBtnDetail').data('id', id);
            $('#actionBtnEdit').data('id', id);
            $('#actionBtnDelete').data('id', id);

            // Abrir el modal de acciones
            $('#actionsModal').modal('show');
        });

        // Cerrar modal de acciones al hacer click en Detail o Edit
        $('#actionBtnDetail, #actionBtnEdit').on('click', function () {
            $('#actionsModal').modal('hide');
        });

        // Cerrar modal de acciones al hacer click en Delete
        $('#actionBtnDelete').on('click', function () {
            $('#actionsModal').modal('hide');
        });

        // Detalle
        $(document).on('click', '.btn-detail', function () {
            const id = $(this).data('id');
            $('#detailContent').addClass('d-none');
            $('#detailLoadingSpinner').removeClass('d-none');
            $('#employeeDetailModal').modal('show');

            $.ajax({
                url: `/employees/${id}`,
                type: 'GET',
                success: function (emp) {
                    // Iniciales del avatar
                    const fullName = (emp.nombres || '') + ' ' + (emp.apellidos || '');
                    const initials = fullName.split(' ').filter(n => n).map(n => n[0]).join('').substring(0, 2).toUpperCase();
                    $('#detailAvatar').text(initials);

                    // Llenar datos
                    $('#detailFullName').text(fullName);
                    $('#detailDni').text(emp.dni || '-');
                    $('#detailEmail').text(emp.email || '-').attr('href', 'mailto:' + emp.email);
                    $('#detailBirthDate').text(emp.fecha_nacimiento ? new Date(emp.fecha_nacimiento).toLocaleDateString('es-PE') : '-');
                    $('#detailArea').text(emp.area || '-');
                    $('#detailCargo').text(emp.cargo || '-');
                    $('#detailLocal').text(emp.local || '-');
                    $('#detailStartDate').text(emp.fecha_inicio ? new Date(emp.fecha_inicio).toLocaleDateString('es-PE') : '-');
                    $('#detailEndDate').text(emp.fecha_fin ? new Date(emp.fecha_fin).toLocaleDateString('es-PE') : '-');
                    $('#detailContractType').text(emp.tipo_contrato || '-');

                    // Estado
                    if (emp.activo) {
                        $('#detailStatusIcon').attr('class', 'fas fa-toggle-on text-success mr-2');
                        $('#detailStatusText').text('{{ __('Active') }}');
                    } else {
                        $('#detailStatusIcon').attr('class', 'fas fa-toggle-off text-secondary mr-2');
                        $('#detailStatusText').text('{{ __('Inactive') }}');
                    }

                    $('#detailLoadingSpinner').addClass('d-none');
                    $('#detailContent').removeClass('d-none');
                },
                error: function () {
                    $('#employeeDetailModal').modal('hide');
                    Swal.fire({
                        icon: 'error',
                        title: '{{ __('Error') }}',
                        text: '{{ __('Could not load employee details.') }}'
                    });
                }
            });
        });

        // Icono de filtros
        $('#filterCollapse').on('show.bs.collapse', function () {
            $('#filterCollapseIcon').css('transform', 'rotate(180deg)');
        });
        $('#filterCollapse').on('hide.bs.collapse', function () {
            $('#filterCollapseIcon').css('transform', 'rotate(0deg)');
        });

        // 8. EXPORTAR CSV
        $('#btnExportCsv').on('click', function() {
            const formData = $('#filterForm').serialize();
            window.location.href = '{{ route("employees.export") }}?' + formData;
        });
    });
</script>
