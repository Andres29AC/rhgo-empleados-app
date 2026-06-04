@include('partials.employee-modal')



<!-- Modal de Acciones del Empleado -->
<div class="modal fade" id="actionsModal" tabindex="-1" role="dialog" aria-labelledby="actionsModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-sm" role="document">
        <div class="modal-content" style="border: none; border-radius: 16px; overflow: hidden; box-shadow: 0 20px 60px rgba(0,0,0,0.15);">
            <div class="modal-header bg-primary text-white py-3" style="border: none;">
                <div>
                    <h6 class="modal-title mb-0" id="actionsModalLabel"><i class="fas fa-cog mr-2"></i>{{ __('Actions') }}</h6>
                    <small class="text-white-50" id="actionsEmployeeName"></small>
                </div>
                <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body p-0">
                <div class="list-group list-group-flush">
                    <button class="list-group-item list-group-item-action py-3 px-4 border-0 btn-detail" id="actionBtnDetail">
                        <i class="fas fa-eye text-primary mr-3"></i>
                        <span class="font-weight-500">{{ __('Details') }}</span>
                    </button>
                    <button class="list-group-item list-group-item-action py-3 px-4 border-0 btn-edit" id="actionBtnEdit">
                        <i class="fas fa-edit text-info mr-3"></i>
                        <span class="font-weight-500">{{ __('Edit') }}</span>
                    </button>

                    <div class="list-group-item py-3 px-4 border-0 d-flex align-items-center justify-content-between">
                        <span><i class="fas fa-toggle-on text-success mr-3"></i><span class="font-weight-500">{{ __('Status') }}</span></span>
                        <div class="custom-control custom-switch">
                            <input type="checkbox" class="custom-control-input status-toggle" id="actionSwitchStatus">
                            <label class="custom-control-label" for="actionSwitchStatus"></label>
                        </div>
                    </div>
                    <button class="list-group-item list-group-item-action py-3 px-4 border-0 text-danger btn-delete" id="actionBtnDelete">
                        <i class="fas fa-trash-alt mr-3"></i>
                        <span class="font-weight-500">{{ __('Delete') }}</span>
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>



<!-- Modal para Resumen de Empleados Activos por Fecha de Corte -->
<div class="modal fade" id="activeSummaryModal" tabindex="-1" role="dialog" aria-labelledby="activeSummaryModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document" style="max-width: 650px;">
        <div class="modal-content border-0 shadow" style="border-radius: 16px; overflow: hidden;">
            <div class="modal-header bg-dark text-white border-0 py-3">
                <h5 class="modal-title font-weight-bold" id="activeSummaryModalLabel">
                    <i class="fas fa-chart-pie mr-2 text-primary"></i>{{ __('Active Employees Summary') }}
                </h5>
                <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body bg-light p-4">
                <div class="row">
                    <!-- Columna Izquierda: Controles -->
                    <div class="col-md-5">
                        <p class="text-muted mb-3" style="font-size: 0.9rem;">{{ __('Summary of active employees on cut-off date.') }}</p>
                        <div class="form-group mb-3">
                            <label for="summaryCutOffDate" class="font-weight-bold text-secondary">{{ __('Cut-off Date') }}</label>
                            <input type="date" class="form-control" id="summaryCutOffDate" value="{{ date('Y-m-d') }}">
                        </div>
                        <button type="button" class="btn btn-primary w-100" id="btnGenerateSummary" style="height: 44px;">
                            <i class="fas fa-play mr-1"></i>{{ __('Generate Report') }}
                        </button>
                    </div>
                    <!-- Columna Derecha: Resultados -->
                    <div class="col-md-7">
                        <div id="summaryLoadingSpinner" class="d-none d-flex flex-column align-items-center justify-content-center text-center py-5">
                            <div class="spinner-border text-primary mb-3" role="status"></div>
                            <p class="text-muted mb-0" style="font-size: 0.9rem;">{{ __('Generating report...') }}</p>
                        </div>

                        <div id="summaryResultsContainer" class="d-none">
                            <h6 class="font-weight-bold text-secondary mb-3"><i class="fas fa-list mr-2"></i>{{ __('Results Grouped by Area') }}</h6>
                            <div class="table-responsive" style="max-height: 320px; overflow-y: auto;">
                                <table class="table table-hover table-sm bg-white shadow-sm mb-0" id="summaryTable" style="border-spacing: 0; border-radius: 8px; overflow: hidden;">
                                    <thead class="bg-light" style="position: sticky; top: 0; z-index: 1;">
                                        <tr>
                                            <th class="py-2 px-3 border-bottom">{{ __('Area') }}</th>
                                            <th class="py-2 px-3 border-bottom text-center">{{ __('Active Count') }}</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <!-- Carga dinámica por AJAX -->
                                    </tbody>
                                </table>
                            </div>
                        </div>
                        <div id="summaryPlaceholder" class="d-flex flex-column align-items-center justify-content-center text-muted py-5">
                            <i class="fas fa-chart-bar mb-3" style="font-size: 2.5rem; opacity: 0.3;"></i>
                            <p class="mb-0" style="font-size: 0.85rem;">{{ __('Select a date and press Generate Report') }}</p>
                        </div>
                    </div>
                </div>
            </div>
            <div class="modal-footer border-0 bg-white">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">{{ __('Close') }}</button>
            </div>
        </div>
    </div>
</div>
<!-- Modal de Detalle de Empleado -->
<div class="modal fade" id="employeeDetailModal" tabindex="-1" role="dialog" aria-labelledby="employeeDetailModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document" style="max-width: 550px;">
        <div class="modal-content border-0 shadow-lg" style="border-radius: 20px; overflow: hidden; background: #f8fafc;">
            <div class="modal-header border-0 py-4 px-4 text-white d-flex align-items-center justify-content-between" style="background: linear-gradient(135deg, #1e293b 0%, #0f172a 100%);">
                <div class="d-flex align-items-center">
                    <div id="detailAvatar" class="avatar-circle bg-primary text-white font-weight-bold d-flex align-items-center justify-content-center mr-3 shadow-sm" style="width: 55px; height: 55px; font-size: 20px; border-radius: 50%; border: 2px solid rgba(255,255,255,0.2);">
                        -
                    </div>
                    <div>
                        <h5 class="modal-title font-weight-bold mb-0 text-white" id="detailFullName">-</h5>
                        <div class="d-flex align-items-center mt-1" style="gap: 6px;">
                            <span id="detailContractBadge" class="badge px-2 py-1 text-white" style="border-radius: 8px; font-size: 0.75rem; background: rgba(255,255,255,0.15); font-weight: 500;">
                                -
                            </span>
                            <span id="detailStatusBadge" class="badge px-2 py-1 text-white" style="border-radius: 8px; font-size: 0.75rem; font-weight: 500;">
                                -
                            </span>
                        </div>
                    </div>
                </div>
                <button type="button" class="close text-white m-0 p-0" data-dismiss="modal" aria-label="Close" style="opacity: 0.8; outline: none; line-height: 1;">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            
            <div class="modal-body p-4">
                <div id="detailLoadingSpinner" class="text-center py-5">
                    <div class="spinner-border text-primary" role="status" style="width: 2.5rem; height: 2.5rem;"></div>
                    <p class="text-muted mt-2 mb-0" style="font-size: 0.9rem;">{{ __('Loading...') }}</p>
                </div>

                <div id="detailDataContainer" class="d-none">
                    <!-- Tabs de Navegacion -->
                    <ul class="nav nav-pills nav-justified mb-4" id="detailTab" role="tablist" style="border-radius: 12px; background-color: #e2e8f0; padding: 5px;">
                        <li class="nav-item">
                            <a class="nav-link active font-weight-bold" id="detail-personal-tab" data-toggle="pill" href="#detail-personal-pane" role="tab" aria-controls="detail-personal-pane" aria-selected="true" style="border-radius: 8px; transition: all 0.2s ease; font-size: 0.85rem; padding: 8px 10px;">
                                <i class="fas fa-user mr-1"></i> {{ __('Personal Data') }}
                            </a>
                        </li>
                        <li class="nav-item mx-1">
                            <a class="nav-link font-weight-bold" id="detail-laboral-tab" data-toggle="pill" href="#detail-laboral-pane" role="tab" aria-controls="detail-laboral-pane" aria-selected="false" style="border-radius: 8px; transition: all 0.2s ease; font-size: 0.85rem; padding: 8px 10px;">
                                <i class="fas fa-briefcase mr-1"></i> {{ __('Labor Data') }}
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link font-weight-bold" id="detail-contrato-tab" data-toggle="pill" href="#detail-contrato-pane" role="tab" aria-controls="detail-contrato-pane" aria-selected="false" style="border-radius: 8px; transition: all 0.2s ease; font-size: 0.85rem; padding: 8px 10px;">
                                <i class="fas fa-file-contract mr-1"></i> {{ __('Contract') }}
                            </a>
                        </li>
                    </ul>

                    <div class="tab-content" id="detailTabContent">
                        <!-- PESTAÑA 1: DATOS PERSONALES -->
                        <div class="tab-pane fade show active" id="detail-personal-pane" role="tabpanel" aria-labelledby="detail-personal-tab">
                            <div class="bg-white p-3 shadow-sm border" style="border-radius: 12px; border-left: 4px solid #6366f1;">
                                <h6 class="font-weight-bold mb-3" style="color: #6366f1;"><i class="fas fa-id-card mr-2"></i>{{ __('Personal Data') }}</h6>
                                <div class="row" style="row-gap: 12px;">
                                    <div class="col-6 mb-2">
                                        <small class="text-muted d-block" style="font-size: 0.75rem; text-transform: uppercase; letter-spacing: 0.5px;">{{ __('DNI') }}</small>
                                        <strong id="detailDni" class="text-dark" style="font-size: 0.95rem;">-</strong>
                                    </div>
                                    <div class="col-6 mb-2">
                                        <small class="text-muted d-block" style="font-size: 0.75rem; text-transform: uppercase; letter-spacing: 0.5px;">{{ __('Birth Date') }}</small>
                                        <strong id="detailBirthDate" class="text-dark" style="font-size: 0.95rem;">-</strong>
                                    </div>
                                    <div class="col-12">
                                        <small class="text-muted d-block" style="font-size: 0.75rem; text-transform: uppercase; letter-spacing: 0.5px;">{{ __('Email Address') }}</small>
                                        <strong id="detailEmail" class="text-dark" style="font-size: 0.95rem;">-</strong>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- PESTAÑA 2: DATOS LABORALES -->
                        <div class="tab-pane fade" id="detail-laboral-pane" role="tabpanel" aria-labelledby="detail-laboral-tab">
                            <div class="bg-white p-3 shadow-sm border" style="border-radius: 12px; border-left: 4px solid #3b82f6;">
                                <h6 class="font-weight-bold text-primary mb-3"><i class="fas fa-briefcase mr-2"></i>{{ __('Labor Data') }}</h6>
                                <div class="row" style="row-gap: 12px;">
                                    <div class="col-6 mb-2">
                                        <small class="text-muted d-block" style="font-size: 0.75rem; text-transform: uppercase; letter-spacing: 0.5px;">{{ __('Area') }}</small>
                                        <strong id="detailArea" class="text-dark" style="font-size: 0.95rem;">-</strong>
                                    </div>
                                    <div class="col-6 mb-2">
                                        <small class="text-muted d-block" style="font-size: 0.75rem; text-transform: uppercase; letter-spacing: 0.5px;">{{ __('Position') }}</small>
                                        <strong id="detailCargo" class="text-dark" style="font-size: 0.95rem;">-</strong>
                                    </div>
                                    <div class="col-6">
                                        <small class="text-muted d-block" style="font-size: 0.75rem; text-transform: uppercase; letter-spacing: 0.5px;">{{ __('Location') }}</small>
                                        <strong id="detailLocal" class="text-dark" style="font-size: 0.95rem;">-</strong>
                                    </div>
                                    <div class="col-6">
                                        <small class="text-muted d-block" style="font-size: 0.75rem; text-transform: uppercase; letter-spacing: 0.5px;">{{ __('Operational Status') }}</small>
                                        <strong id="detailStatusText" class="text-dark" style="font-size: 0.95rem;">-</strong>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- PESTAÑA 3: CONTRATO -->
                        <div class="tab-pane fade" id="detail-contrato-pane" role="tabpanel" aria-labelledby="detail-contrato-tab">
                            <div id="detailContractCard" class="bg-white p-3 shadow-sm border d-none" style="border-radius: 12px; border-left: 4px solid #10b981;">
                                <h6 class="font-weight-bold text-success mb-3"><i class="fas fa-file-contract mr-2"></i>{{ __('Contract Data') }}</h6>
                                <div class="row" style="row-gap: 12px;">
                                    <div class="col-6 mb-2">
                                        <small class="text-muted d-block" style="font-size: 0.75rem; text-transform: uppercase; letter-spacing: 0.5px;">{{ __('Start Date') }}</small>
                                        <strong id="detailStartDate" class="text-dark" style="font-size: 0.95rem;">-</strong>
                                    </div>
                                    <div class="col-6 mb-2">
                                        <small class="text-muted d-block" style="font-size: 0.75rem; text-transform: uppercase; letter-spacing: 0.5px;">{{ __('End Date') }}</small>
                                        <strong id="detailEndDate" class="text-dark" style="font-size: 0.95rem;">-</strong>
                                    </div>
                                    <div class="col-6">
                                        <small class="text-muted d-block" style="font-size: 0.75rem; text-transform: uppercase; letter-spacing: 0.5px;">{{ __('Contract Seniority') }}</small>
                                        <strong id="detailContractAge" class="text-dark" style="font-size: 0.95rem;">-</strong>
                                    </div>
                                    <div id="detailProgressCol" class="col-6 d-none">
                                        <small class="text-muted d-block" style="font-size: 0.75rem; text-transform: uppercase; letter-spacing: 0.5px;">{{ __('Progress / Status') }}</small>
                                        <span id="detailRemainingBadge" class="badge px-2 py-1 font-weight-bold mt-1" style="font-size: 0.75rem; border-radius: 12px;">
                                            -
                                        </span>
                                    </div>
                                </div>
                            </div>

                            <div id="detailNoContractAlert" class="bg-white p-4 shadow-sm border text-center text-muted d-none" style="border-radius: 12px;">
                                <i class="fas fa-exclamation-circle text-warning mb-2" style="font-size: 2rem; opacity: 0.8;"></i>
                                <p class="mb-0 font-weight-500" style="font-size: 0.95rem;">{{ __('No active contract registered.') }}</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="modal-footer border-0 bg-white px-4 py-3 justify-content-end">
                <button type="button" class="btn btn-secondary px-4 py-2" data-dismiss="modal" style="border-radius: 10px; font-weight: 600; font-size: 0.9rem; box-shadow: none;">
                    {{ __('Close') }}
                </button>
            </div>
        </div>
    </div>
</div>

<style>
/* CSS Timeline estilo Premium */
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
