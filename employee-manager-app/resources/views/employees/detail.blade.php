@extends('layouts.app')

@section('content')

<div class="container-fluid px-md-5">
    <div class="row">
        <!-- Encabezado -->
        <div class="col-12 mb-4">
            <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center bg-white p-4 shadow-sm" style="border-radius: 16px;">
                <div>
                    <h2 class="font-weight-bold text-dark mb-1">
                        <a href="{{ route('employees.index') }}" class="text-secondary mr-2" title="{{ __('Back to Employees') }}"><i class="fas fa-arrow-left"></i></a>
                        {{ __('Employee Profile') }}
                    </h2>
                    <p class="text-muted mb-0">{{ __('Employee work and contract profile.') }}</p>
                </div>
                <div class="mt-3 mt-md-0 d-flex text-right" style="gap: 8px;">
                    <a href="{{ route('employees.index') }}" class="btn btn-outline-primary shadow-sm">
                        <i class="fas fa-list mr-2"></i>{{ __('Back to Employees') }}
                    </a>
                </div>
            </div>
        </div>

        <div class="col-12 col-lg-10 mx-auto">
            <!-- Selector de Pestañas (Tabs) con Altura Sleek -->
            <ul class="nav nav-pills nav-justified mb-4 bg-white p-2 shadow-sm" id="detailTab" role="tablist" style="border-radius: 16px;">
                <li class="nav-item">
                    <a class="nav-link active font-weight-bold py-2" id="detail-info-tab" data-toggle="pill" href="#detail-info" role="tab" aria-controls="detail-info" aria-selected="true" style="border-radius: 12px; transition: all 0.2s ease;">
                        <i class="fas fa-user-circle mr-2" style="font-size: 1.1rem;"></i> {{ __('Employee Information') }}
                    </a>
                </li>
                <li class="nav-item mx-1">
                    <a class="nav-link font-weight-bold py-2" id="detail-history-tab" data-toggle="pill" href="#detail-history" role="tab" aria-controls="detail-history" aria-selected="false" style="border-radius: 12px; transition: all 0.2s ease;">
                        <i class="fas fa-file-contract mr-2" style="font-size: 1.1rem;"></i> {{ __('Employee History') }}
                    </a>
                </li>
            </ul>

            <div class="tab-content" id="detailTabContent">
                <!-- TAB 1: INFORMACIÓN -->
                <div class="tab-pane fade show active" id="detail-info" role="tabpanel" aria-labelledby="detail-info-tab">
                    <!-- Ficha de Información del Empleado -->
                    <div class="card border-0 shadow-sm p-4" style="border-radius: 16px; border-left: 5px solid var(--primary);">
                        <div class="row align-items-center">
                            @php
                                $fullName = $employee->nombres . ' ' . $employee->apellidos;
                                $initials = strtoupper(substr($employee->nombres, 0, 1) . substr($employee->apellidos, 0, 1));
                            @endphp
                            <div class="col-md-4 text-center mb-4 mb-md-0 border-right border-secondary-50 pr-md-4 d-flex flex-column align-items-center justify-content-center">
                                <div class="avatar-circle mb-3 bg-primary text-white font-weight-bold d-flex align-items-center justify-content-center" style="width: 120px; height: 120px; font-size: 44px; border-radius: 50%; border: 3px solid #e2e8f0; box-shadow: 0 4px 6px -1px rgba(0,0,0,0.1);">
                                    {{ $initials }}
                                </div>
                                <h4 class="font-weight-bold mb-1 text-dark">{{ $fullName }}</h4>
                                @if($employee->activeContract)
                                    @php
                                        $contractTypes = [
                                            'Indefinite' => __('Indefinite'),
                                            'Temporal' => __('Temporal'),
                                            'By Project' => __('By Project'),
                                            'Part Time' => __('Part Time')
                                        ];
                                        $activeType = $contractTypes[$employee->activeContract->tipo_contrato] ?? $employee->activeContract->tipo_contrato;
                                    @endphp
                                    <div class="mt-2 d-flex justify-content-center flex-wrap" style="gap: 6px;">
                                        <span class="badge badge-primary px-3 py-2" style="border-radius: 12px; font-size: 0.85rem;">
                                            {{ $activeType }}
                                        </span>
                                        <span class="badge badge-success px-3 py-2" style="border-radius: 12px; font-size: 0.85rem;">
                                            {{ __('Current') }}
                                        </span>
                                    </div>
                                @else
                                    <span class="badge badge-secondary px-3 py-2 mt-2" style="border-radius: 12px; font-size: 0.85rem;">
                                        {{ __('No Active Contract') }}
                                    </span>
                                @endif
                            </div>
                            <div class="col-md-8 pl-md-5">
                                <h5 class="font-weight-bold text-secondary mb-3 pb-2 border-bottom"><i class="fas fa-briefcase mr-2 text-primary"></i>{{ __('Labor Data') }}</h5>
                                <div class="row">
                                    <div class="col-sm-6 mb-2">
                                        <small class="text-muted d-block">{{ __('Area') }}</small>
                                        <strong class="text-dark">{{ $employee->area ? $employee->area->nombre : '-' }}</strong>
                                    </div>
                                    <div class="col-sm-6 mb-2">
                                        <small class="text-muted d-block">{{ __('Position') }}</small>
                                        <strong class="text-dark">{{ $employee->cargo ? $employee->cargo->nombre : '-' }}</strong>
                                    </div>
                                    <div class="col-sm-6">
                                        <small class="text-muted d-block">{{ __('Location') }}</small>
                                        <strong class="text-dark">{{ $employee->local ? $employee->local->nombre : '-' }}</strong>
                                    </div>
                                    <div class="col-sm-6">
                                        <small class="text-muted d-block">{{ __('Operational Status') }}</small>
                                        <strong class="{{ $employee->activo ? 'text-success' : 'text-secondary' }}">
                                            <i class="fas {{ $employee->activo ? 'fa-toggle-on' : 'fa-toggle-off' }} mr-1"></i>
                                            {{ $employee->activo ? __('Employee Active (Alta)') : __('Employee Inactive (Baja)') }}
                                        </strong>
                                    </div>
                                </div>

                                <h5 class="font-weight-bold text-secondary mt-4 mb-3 pb-2 border-bottom"><i class="fas fa-file-contract mr-2 text-primary"></i>{{ __('Contract Data') }}</h5>
                                @if($employee->activeContract)
                                    <div class="row">
                                        <div class="col-sm-6 mb-2">
                                            <small class="text-muted d-block">{{ __('Start Date') }}</small>
                                            <strong class="text-dark">{{ $employee->activeContract->fecha_inicio->format('d/m/Y') }}</strong>
                                        </div>
                                        <div class="col-sm-6 mb-2">
                                            <small class="text-muted d-block">{{ __('End Date') }}</small>
                                            <strong class="text-dark">{{ $employee->activeContract->fecha_fin ? $employee->activeContract->fecha_fin->format('d/m/Y') : __('Indefinite (Permanent)') }}</strong>
                                        </div>
                                        <div class="col-sm-6">
                                            <small class="text-muted d-block">{{ __('Contract Seniority') }}</small>
                                            <strong class="text-dark">{{ $employee->present()->activeContractElapsedString }}</strong>
                                        </div>
                                        @if($details = $employee->present()->activeContractExpirationDetails)
                                            <div class="col-sm-6">
                                                <small class="text-muted d-block">{{ __('Progress / Status') }}</small>
                                                <span class="badge {{ $details['badge_class'] }} px-2 py-1 font-weight-bold" style="font-size: 0.75rem; border-radius: 12px;">
                                                    {{ $details['label'] }} ({{ $details['percentage'] }}%)
                                                </span>
                                            </div>
                                        @endif
                                    </div>
                                @else
                                    <p class="text-muted mb-0"><i class="fas fa-exclamation-circle mr-1 text-warning"></i>{{ __('No active contract registered.') }}</p>
                                @endif


                            </div>
                        </div>
                    </div>
                </div>

                <!-- TAB 2: HISTORIAL DE CONTRATOS -->
                <div class="tab-pane fade" id="detail-history" role="tabpanel" aria-labelledby="detail-history-tab">
                    <!-- Ficha de Contratos -->
                    @include('components.contract-history', ['employee' => $employee])
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Modal para Renovación de Contrato -->
<div class="modal fade" id="renewContractModal" tabindex="-1" role="dialog" aria-labelledby="renewContractModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document" style="max-width: 450px;">
        <div class="modal-content border-0 shadow" style="border-radius: 16px; overflow: hidden;">
            <div class="modal-header bg-success text-white border-0 py-3">
                <h5 class="modal-title font-weight-bold" id="renewContractModalLabel">
                    <i class="fas fa-sync mr-2"></i>{{ __('Renew Contract') }}
                </h5>
                <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <form id="renewContractForm" novalidate>
                <div class="modal-body bg-light p-4">
                    <input type="hidden" name="employee_id" value="{{ $employee->id }}">
                    <div class="form-group">
                        <label for="renew_tipo_contrato">{{ __('Contract Type') }} <span class="text-danger">*</span></label>
                        <select class="form-control custom-select" id="renew_tipo_contrato" name="tipo_contrato" required>
                            <option value="" disabled selected>{{ __('Select Contract Type') }}</option>
                            <option value="Indefinite">{{ __('Indefinite') }}</option>
                            <option value="Temporal">{{ __('Temporal') }}</option>
                            <option value="By Project">{{ __('By Project') }}</option>
                            <option value="Part Time">{{ __('Part Time') }}</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label for="renew_fecha_inicio">{{ __('Start Date') }} <span class="text-danger">*</span></label>
                        <input type="date" class="form-control" id="renew_fecha_inicio" name="fecha_inicio" required>
                    </div>
                    <div class="form-group mb-0">
                        <label for="renew_fecha_fin">{{ __('End Date') }}</label>
                        <input type="date" class="form-control" id="renew_fecha_fin" name="fecha_fin">
                    </div>
                </div>
                <div class="modal-footer bg-white border-0 justify-content-center pt-2 pb-3">
                    <button type="button" class="btn btn-secondary mr-2" data-dismiss="modal">{{ __('Cancel') }}</button>
                    <button type="submit" class="btn btn-success"><i class="fas fa-save mr-1"></i>{{ __('Renew Contract') }}</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
    $(function () {
        // Abrir modal de renovación
        $(document).on('click', '#btnRenewContract', function () {
            $('#renewContractForm')[0].reset();
            $('#renewContractModal').modal('show');
        });

        // Cambio de Horizontal y Vertical
        $(document).on('change', 'input[name="timeline_direction_mode"]', function () {
            var selectedMode = $(this).closest('label').attr('id');
            if (selectedMode === 'btn-timeline-vertical') {
                $('#view-timeline-horizontal').hide();
                $('#view-timeline-vertical').show();
            } else {
                $('#view-timeline-vertical').hide();
                $('#view-timeline-horizontal').show();
            }
        });

        // jQuery Validate para la renovación
        $('#renewContractForm').validate({
            rules: {
                tipo_contrato: { required: true },
                fecha_inicio: { required: true, date: true },
                fecha_fin: { date: true }
            },
            submitHandler: function (form) {
                $.ajax({
                    url: "{{ route('employees.renew', $employee->id) }}",
                    type: 'POST',
                    data: $(form).serialize(),
                    success: function (response) {
                        $('#renewContractModal').modal('hide');
                        Swal.fire({
                            icon: 'success',
                            title: "{{ __('Contract Renewed') }}",
                            text: response.message
                        }).then(() => {
                            window.location.reload(); // Recargar página para mostrar el nuevo historial y datos actualizados
                        });
                    },
                    error: function () {
                        Swal.fire({
                            icon: 'error',
                            title: "{{ __('Error') }}",
                            text: "{{ __('Could not renew contract. Check that the end date is not prior to the start date.') }}"
                        });
                    }
                });
            }
        });
    });
</script>
@endsection
