@include('partials.employee-modal')

<!-- Modal de Detalle de Empleado -->
<div class="modal fade" id="employeeDetailModal" tabindex="-1" role="dialog" aria-labelledby="employeeDetailModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered" role="document">
        <div class="modal-content" style="border: none; border-radius: 16px; overflow: hidden;">
            <div class="modal-header bg-primary text-white" style="border: none;">
                <h5 class="modal-title" id="employeeDetailModalLabel"><i class="fas fa-user mr-2"></i>{{ __('Employee Details') }}</h5>
                <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body bg-light p-4">
                <div id="detailLoadingSpinner" class="text-center py-5">
                    <div class="spinner-border text-primary" role="status"><span class="sr-only">{{ __('Loading...') }}</span></div>
                </div>
                <div id="detailContent" class="d-none">
                    <div class="row">
                        <!-- Avatar -->
                        <div class="col-md-3 d-flex justify-content-center align-items-start mb-3 mb-md-0">
                            <div class="avatar-circle" id="detailAvatar" style="width: 120px; height: 120px; background-color: #60a5fa; font-size: 48px;"></div>
                        </div>
                        <!-- Info -->
                        <div class="col-md-9">
                            <h4 class="font-weight-bold" id="detailFullName"></h4>
                            <p class="text-muted mb-1"><i class="fas fa-id-card mr-2"></i>{{ __('DNI') }}: <strong id="detailDni"></strong></p>
                            <p class="text-muted mb-1"><i class="fas fa-envelope mr-2"></i>{{ __('Email') }}: <a href="#" id="detailEmail"></a></p>
                            <p class="text-muted mb-1"><i class="fas fa-birthday-cake mr-2"></i>{{ __('Birth Date') }}: <strong id="detailBirthDate"></strong></p>
                            <p class="text-muted mb-1"><i class="fas fa-building mr-2"></i>{{ __('Area') }} / {{ __('Position') }}: <strong id="detailArea"></strong> / <strong id="detailCargo"></strong></p>
                            <p class="text-muted mb-1"><i class="fas fa-map-marker-alt mr-2"></i>{{ __('Location') }}: <strong id="detailLocal"></strong></p>
                            <p class="text-muted mb-1"><i class="fas fa-calendar-alt mr-2"></i>{{ __('Start Date') }}: <strong id="detailStartDate"></strong></p>
                            <p class="text-muted mb-1"><i class="fas fa-calendar-times mr-2"></i>{{ __('End Date') }}: <strong id="detailEndDate"></strong></p>
                            <p class="text-muted mb-1"><i class="fas fa-file-contract mr-2"></i>{{ __('Contract Type') }}: <strong id="detailContractType"></strong></p>
                            <p class="text-muted mb-1">
                                <i class="fas mr-2" id="detailStatusIcon"></i>
                                <span id="detailStatusText"></span>
                            </p>
                        </div>
                    </div>
                </div>
            </div>
            <div class="modal-footer" style="border: none;">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">{{ __('Close') }}</button>
            </div>
        </div>
    </div>
</div>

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

